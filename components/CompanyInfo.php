<?php

/**
 * 企業情報ブロック
 * 使用例：
 * <?php get_template_part('components/CompanyInfo'); ?>
 */


$section_id = $args['id'] ?? '';
?>

<section class="company-info" <?php echo $section_id ? 'id="' . esc_attr($section_id) . '"' : ''; ?>>
    <div class="company-info__inner">
        <?php
        get_template_part('components/Heading', null, [
            'text'   => '企業情報',
            'type'   => 'h2',
            'class'  => 'company-info__heading',
        ]);
        ?>
        <div class="company-info__body">

            <dl class="company-info__list">
                <div class="company-info__item">
                    <dt class="company-info__dt">
                        会社名
                    </dt>
                    <dd class="company-info__dd">
                        虎彦株式会社
                    </dd>
                </div>
                <div class="company-info__item">
                    <dt class="company-info__dt">
                        所在地
                    </dt>
                    <dd class="company-info__dd">
                        <address>
                            宮崎県延岡市幸町1-20
                        </address>
                    </dd>
                </div>
                <div class="company-info__item">
                    <dt class="company-info__dt">
                        定休日
                    </dt>
                    <dd class="company-info__dd">
                        毎月第4水曜日<br>
                        ※変更となる場合がございます。最新の情報はホームページおよび店頭にてご確認ください。
                    </dd>
                </div>
                <div class="company-info__item">
                    <dt class="company-info__dt">
                        電話番号
                    </dt>
                    <dd class="company-info__dd">
                        <address>
                            0982-32-5500
                        </address>
                    </dd>
                </div>
                <div class="company-info__item">
                    <dt class="company-info__dt">
                        FAX
                    </dt>
                    <dd class="company-info__dd">
                        <address>
                            0982-21-7107
                        </address>
                    </dd>
                </div>
                <div class="company-info__item">
                    <dt class="company-info__dt">
                        代表者
                    </dt>
                    <dd class="company-info__dd">
                        代表取締役社長　上田耕市
                    </dd>
                </div>
                <div class="company-info__item">
                    <dt class="company-info__dt">
                        創業年
                    </dt>
                    <dd class="company-info__dd">
                        昭和24年創業
                    </dd>
                </div>

                <div class="company-info__item">
                    <dt class="company-info__dt">
                        業種
                    </dt>
                    <dd class="company-info__dd">
                        和洋菓子製造販売
                    </dd>
                </div>

            </dl>

            <div class="company-info__map">
                <iframe class="company-info__map-iframe" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3361.696089902889!2d131.66972967565496!3d32.5876281737433!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x35471ead0a5713a3%3A0xbaf0b039b89a9a02!2z6aKo44Gu6I-T5a2QIOiZjuW9pg!5e0!3m2!1sja!2sjp!4v1775538530802!5m2!1sja!2sjp" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>

        </div>
    </div>

</section>