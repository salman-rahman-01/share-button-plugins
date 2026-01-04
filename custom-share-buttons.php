<?php
/**
 * Plugin Name: Custom Share Buttons for Elementor
 * Description: Elementor Share Buttons widget clone with support for TikTok, WhatsApp, Threads, X (Twitter), Pinterest, Telegram, Email, Print and more.
 * Version:     1.0.1
 * Author:      Salman Rahman
 * Author URI:  https://github.com/salman-rahman-01
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

add_action( 'elementor/widgets/register', function( $widgets_manager ) {

    class Custom_Share_Buttons extends \Elementor\Widget_Base {

        public function get_name() {
            return 'custom_share_buttons';
        }

        public function get_title() {
            return 'Share Buttons (Custom)';
        }

        public function get_icon() {
            return 'eicon-share';
        }

        public function get_categories() {
            return [ 'general' ];
        }

        protected function register_controls() {

            $this->start_controls_section(
                'content_section',
                [
                    'label' => 'Share Buttons',
                ]
            );

            $repeater = new \Elementor\Repeater();

            $repeater->add_control(
                'network',
                [
                    'label' => 'Network',
                    'type' => \Elementor\Controls_Manager::SELECT,
                    'default' => 'facebook',
                    'options' => [
                        'facebook'  => 'Facebook',
                        'twitter'   => 'X (Twitter)',
                        'linkedin'  => 'LinkedIn',
                        'pinterest' => 'Pinterest',
                        'reddit'    => 'Reddit',
                        'whatsapp'  => 'WhatsApp',
                        'telegram'  => 'Telegram',
                        'tumblr'    => 'Tumblr',
                        'vk'        => 'VK',
                        'ok'        => 'OK',
                        'pocket'    => 'Pocket',
                        'xing'      => 'Xing',
                        'threads'   => 'Threads',
                        'email'     => 'Email',
                        'print'     => 'Print',
                        'tiktok'    => 'TikTok',
                    ],
                ]
            );

            $this->add_control(
                'buttons',
                [
                    'type'        => \Elementor\Controls_Manager::REPEATER,
                    'fields'      => $repeater->get_controls(),
                    'default'     => [
                        [ 'network' => 'facebook' ],
                        [ 'network' => 'twitter' ],
                        [ 'network' => 'linkedin' ],
                        [ 'network' => 'pinterest' ],
                        [ 'network' => 'reddit' ],
                        [ 'network' => 'whatsapp' ],
                        [ 'network' => 'telegram' ],
                        [ 'network' => 'threads' ],
                        [ 'network' => 'email' ],
                        [ 'network' => 'print' ],
                        [ 'network' => 'tiktok' ],
                    ],
                    'title_field' => '{{{ network }}}',
                ]
            );

            $this->end_controls_section();
        }

        protected function render() {

            $settings = $this->get_settings_for_display();

            $share_url   = rawurlencode( get_permalink() ?: home_url() );
            $share_title = rawurlencode( get_the_title() ?: get_bloginfo( 'name' ) );

            // Optional: Get featured image for better Pinterest sharing
            $share_media = '';
            if ( has_post_thumbnail() ) {
                $share_media = '&media=' . rawurlencode( wp_get_attachment_url( get_post_thumbnail_id() ) );
            }

            $networks = [
                'facebook' => [
                    'url'   => "https://www.facebook.com/sharer/sharer.php?u={$share_url}",
                    'icon'  => 'fab fa-facebook-f',
                    'label' => 'Facebook',
                    'bg'    => '#1877F2',
                ],
                'twitter' => [
                    'url'   => "https://x.com/intent/tweet?url={$share_url}&text={$share_title}",
                    'icon'  => 'fab fa-x-twitter',
                    'label' => 'X (Twitter)',
                    'bg'    => '#000000',
                ],
                'linkedin' => [
                    'url'   => "https://www.linkedin.com/sharing/share-offsite/?url={$share_url}",
                    'icon'  => 'fab fa-linkedin-in',
                    'label' => 'LinkedIn',
                    'bg'    => '#0A66C2',
                ],
                'pinterest' => [
                    'url'   => "https://pinterest.com/pin/create/button/?url={$share_url}{$share_media}&description={$share_title}",
                    'icon'  => 'fab fa-pinterest-p',
                    'label' => 'Pinterest',
                    'bg'    => '#E60023',
                ],
                'reddit' => [
                    'url'   => "https://www.reddit.com/submit?url={$share_url}&title={$share_title}",
                    'icon'  => 'fab fa-reddit-alien',
                    'label' => 'Reddit',
                    'bg'    => '#FF4500',
                ],
                'whatsapp' => [
                    'url'   => "https://api.whatsapp.com/send?text={$share_title}%20{$share_url}",
                    'icon'  => 'fab fa-whatsapp',
                    'label' => 'WhatsApp',
                    'bg'    => '#25D366',
                ],
                'telegram' => [
                    'url'   => "https://t.me/share/url?url={$share_url}&text={$share_title}",
                    'icon'  => 'fab fa-telegram-plane',
                    'label' => 'Telegram',
                    'bg'    => '#0088cc',
                ],
                'tumblr' => [
                    'url'   => "https://www.tumblr.com/widgets/share/tool?canonicalUrl={$share_url}&title={$share_title}",
                    'icon'  => 'fab fa-tumblr',
                    'label' => 'Tumblr',
                    'bg'    => '#35465C',
                ],
                'vk' => [
                    'url'   => "https://vk.com/share.php?url={$share_url}&title={$share_title}",
                    'icon'  => 'fab fa-vk',
                    'label' => 'VK',
                    'bg'    => '#4C75A3',
                ],
                'ok' => [
                    'url'   => "https://connect.ok.ru/offer?url={$share_url}&title={$share_title}",
                    'icon'  => 'fab fa-odnoklassniki',
                    'label' => 'OK',
                    'bg'    => '#EE8208',
                ],
                'pocket' => [
                    'url'   => "https://getpocket.com/save?url={$share_url}&title={$share_title}",
                    'icon'  => 'fab fa-get-pocket',
                    'label' => 'Pocket',
                    'bg'    => '#EF4056',
                ],
                'xing' => [
                    'url'   => "https://www.xing.com/spi/shares/new?url={$share_url}",
                    'icon'  => 'fab fa-xing',
                    'label' => 'Xing',
                    'bg'    => '#006567',
                ],
                'threads' => [
                    'url'   => "https://www.threads.net/intent/post?text={$share_title}%20{$share_url}",
                    'icon'  => 'fab fa-threads',
                    'label' => 'Threads',
                    'bg'    => '#000000',
                ],
                'email' => [
                    'url'   => "mailto:?subject={$share_title}&body={$share_url}",
                    'icon'  => 'fas fa-envelope',
                    'label' => 'Email',
                    'bg'    => '#666666',
                ],
                'print' => [
                    'url'   => "javascript:window.print();",
                    'icon'  => 'fas fa-print',
                    'label' => 'Print',
                    'bg'    => '#444444',
                ],
                'tiktok' => [
                    'url'   => "https://www.tiktok.com/share?url={$share_url}",
                    'icon'  => 'fab fa-tiktok',
                    'label' => 'TikTok',
                    'bg'    => '#000000',
                ],
            ];
            ?>

            <div class="custom-share-buttons" style="display:flex;gap:8px;flex-wrap:wrap;">
                <?php foreach ( $settings['buttons'] as $item ) :
                    if ( ! isset( $networks[ $item['network'] ] ) ) {
                        continue;
                    }
                    $net = $networks[ $item['network'] ];
                ?>
                    <a href="<?php echo esc_url( $net['url'] ); ?>"
                       target="_blank"
                       rel="nofollow noopener"
                       style="display:flex;align-items:center;gap:8px;padding:10px 14px;
                              background:<?php echo esc_attr( $net['bg'] ); ?>;
                              color:#fff;border-radius:4px;text-decoration:none;font-size:14px;">
                        <i class="<?php echo esc_attr( $net['icon'] ); ?>" style="font-size:18px;"></i>
                        <span><?php echo esc_html( $net['label'] ); ?></span>
                    </a>
                <?php endforeach; ?>
            </div>
            <?php
        }
    }

    $widgets_manager->register( new Custom_Share_Buttons() );

} );