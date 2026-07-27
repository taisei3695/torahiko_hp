(function (wp) {
  const { registerBlockType } = wp.blocks;
  const { createElement: el, Fragment } = wp.element;
  const {
    MediaPlaceholder,
    MediaUploadCheck,
    RichText,
    BlockControls,
    useBlockProps,
  } = wp.blockEditor;
  const { ToolbarGroup, ToolbarButton } = wp.components;

  registerBlockType("torahiko-hp/media-text-custom", {
    edit: function (props) {
      const { attributes, setAttributes } = props;
      const { imagePc, imageSp, layout, content } = attributes;

      const selectImage = (field, img) => {
        if (!img?.url) {
          setAttributes({ [field]: img });
          return;
        }

        const newImg = {
          ...img,
          url: img.url.replace(/^http:\/\//, "https://"),
        };

        setAttributes({ [field]: newImg });
      };


      const removeImage = (field) => setAttributes({ [field]: null });

      const blockProps = useBlockProps({
        className: `wp-block wp-block-media-text-custom layout-${layout} is-stacked-on-mobile`,
        style:
          layout === "top"
            ? { display: "block" }
            : {
                display: "grid",
                gridTemplateColumns: "1fr 1fr",
                gap: "1rem",
              },
      });

      // ---- レイアウト構造を切り替える関数 ----
      const renderLayout = () => {
        const mediaArea = el(
          "div",
          { className: "wp-block-media-text__media" },
          // PC画像
          !imagePc
            ? el(
                MediaUploadCheck,
                {},
                el(MediaPlaceholder, {
                  onSelect: (img) => selectImage("imagePc", img),
                  allowedTypes: ["image"],
                  labels: { title: "PC画像" },
                })
              )
            : el(
                "div",
                { className: "media-preview" },
                el("img", { src: imagePc.url, alt: "PC画像" }),
                el(
                  "button",
                  {
                    type: "button",
                    className: "components-button is-secondary",
                    onClick: () => removeImage("imagePc"),
                  },
                  "PC画像を消去"
                )
              ),
          // SP画像
          !imageSp
            ? el(
                MediaUploadCheck,
                {},
                el(MediaPlaceholder, {
                  onSelect: (img) => selectImage("imageSp", img),
                  allowedTypes: ["image"],
                  labels: { title: "SP画像" },
                })
              )
            : el(
                "div",
                { className: "media-preview" },
                el("img", { src: imageSp.url, alt: "SP画像" }),
                el(
                  "button",
                  {
                    type: "button",
                    className: "components-button is-secondary",
                    onClick: () => removeImage("imageSp"),
                  },
                  "SP画像を消去"
                )
              )
        );

        const contentArea = el(
          "div",
          {
            className:
              "wp-block-media-text__content block-editor-block-list__layout",
          },
          el(RichText, {
            tagName: "div",
            className: "content",
            value: content,
            onChange: (val) => setAttributes({ content: val }),
            placeholder: "コンテンツを入力...",
          })
        );

        switch (layout) {
          case "right":
            return [contentArea, mediaArea];
          case "top":
            return [mediaArea, contentArea];
          case "left":
          default:
            return [mediaArea, contentArea];
        }
      };

      return el(
        Fragment,
        null,
        // 🔹 ToolbarGroupでレイアウト切り替え
        el(
          BlockControls,
          null,
          el(
            ToolbarGroup,
            null,
            el(ToolbarButton, {
              icon: "align-pull-left",
              label: "画像を左に",
              isPressed: layout === "left",
              onClick: () => setAttributes({ layout: "left" }),
            }),
            el(ToolbarButton, {
              icon: "align-pull-right",
              label: "画像を右に",
              isPressed: layout === "right",
              onClick: () => setAttributes({ layout: "right" }),
            }),
            el(ToolbarButton, {
              icon: "align-center",
              label: "画像を上に",
              isPressed: layout === "top",
              onClick: () => setAttributes({ layout: "top" }),
            })
          )
        ),

        // 🔹 メイン構造
        el("div", blockProps, ...renderLayout())
      );
    },

    save: () => null,
  });
})(window.wp);

