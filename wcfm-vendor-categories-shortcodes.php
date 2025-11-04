<?php
/**
 * Plugin Name: WCFM Vendor Categories Shortcodes
 * Plugin URI: https://github.com/i2sac/wcfm-vendor-categories-shortcodes
 * Description: Shortcodes pour lister les catégories WCFM et afficher les boutiques filtrées par catégorie via custom field multisélection.
 * Version: 2.2.0
 * Author: Louis Isaac DIOUF
 * Author URI: https://github.com/i2sac
 * Text Domain: wcfm-vendor-categories
 * Domain Path: /languages
 *
 * Requires at least: 5.0
 * Tested up to: 6.3
 *
 * WC requires at least: 3.0.0
 * WC tested up to: 8.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'WCFM_VENDOR_CATEGORIES_VERSION', '2.2.0' );
define( 'WCFM_VENDOR_CATEGORIES_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'WCFM_VENDOR_CATEGORIES_PLUGIN_PATH', plugin_dir_path( __FILE__ ) );

class WCFM_Vendor_Categories_Shortcodes {

    private static $instance = null;

    private $categories_field_name = 'categories-de-produits-et-services';

    private $default_category_base = 'vendor-category';

    public static function get_instance() {
        if ( null === self::$instance ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        add_action( 'init', array( $this, 'init' ) );
        add_action( 'init', array( $this, 'register_routes' ) );
        add_filter( 'query_vars', array( $this, 'register_query_vars' ) );
        add_filter( 'template_include', array( $this, 'template_loader' ) );
        add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), array( $this, 'add_plugin_action_links' ) );
        add_filter( 'document_title_parts', array( $this, 'modify_document_title' ), 99, 1 );
        add_filter( 'wp_title', array( $this, 'modify_wp_title' ), 99, 2 );
        add_action( 'wp_head', array( $this, 'add_title_override' ), 1 );
        register_activation_hook( __FILE__, array( $this, 'activate' ) );
        register_deactivation_hook( __FILE__, array( $this, 'deactivate' ) );
    }

    public function init() {
        if ( ! $this->check_dependencies() ) {
            add_action( 'admin_notices', array( $this, 'dependencies_notice' ) );
            return;
        }

        load_plugin_textdomain( 'wcfm-vendor-categories', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );

        add_shortcode( 'wcfm_categories_list', array( $this, 'categories_list_shortcode' ) );
        add_shortcode( 'wcfm_category_stores', array( $this, 'category_stores_shortcode' ) );
        add_shortcode( 'wcfm_conditional_menu_link', array( $this, 'conditional_menu_link_shortcode' ) );

        add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_styles' ) );

        add_action( 'admin_menu', array( $this, 'add_admin_menu' ) );
        add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_admin_scripts' ) );
    }

    public function register_routes() {
        add_rewrite_rule(
            $this->get_category_base() . '/([^/]+)/?$',
            'index.php?wcfm_vendor_category=$matches[1]',
            'top'
        );
    }

    public function register_query_vars( $vars ) {
        $vars[] = 'wcfm_vendor_category';
        return $vars;
    }

    public function template_loader( $template ) {
        $category_slug = get_query_var( 'wcfm_vendor_category' );
        if ( empty( $category_slug ) ) {
            return $template;
        }

        $custom_template = locate_template( array( 'wcfm-vendor-category.php' ) );
        if ( $custom_template ) {
            return $custom_template;
        }

        $plugin_template = WCFM_VENDOR_CATEGORIES_PLUGIN_PATH . 'templates/vendor-category-archive.php';
        if ( file_exists( $plugin_template ) ) {
            return $plugin_template;
        }

        return $template;
    }

    public function modify_document_title( $title_parts ) {
        $category_slug = get_query_var( 'wcfm_vendor_category' );
        
        if ( ! empty( $category_slug ) ) {
            // Récupérer toutes les catégories
            $categories_data = $this->get_all_categories_with_vendors();
            
            // Trouver le label de la catégorie
            $category_label = isset( $categories_data[ $category_slug ] ) 
                ? $categories_data[ $category_slug ]['label'] 
                : ucfirst( str_replace( array( '-', '_' ), ' ', $category_slug ) );
            
            // Modifier le titre
            $title_parts['title'] = sprintf( 
                __( 'Rayon - %s', 'wcfm-vendor-categories' ), 
                $category_label 
            );
        }
        
        return $title_parts;
    }

    public function modify_wp_title( $title, $sep ) {
        $category_slug = get_query_var( 'wcfm_vendor_category' );
        
        if ( ! empty( $category_slug ) ) {
            // Récupérer toutes les catégories
            $categories_data = $this->get_all_categories_with_vendors();
            
            // Trouver le label de la catégorie
            $category_label = isset( $categories_data[ $category_slug ] ) 
                ? $categories_data[ $category_slug ]['label'] 
                : ucfirst( str_replace( array( '-', '_' ), ' ', $category_slug ) );
            
            // Modifier le titre
            $title = sprintf( 
                __( 'Rayon - %s %s ', 'wcfm-vendor-categories' ), 
                $category_label,
                $sep
            );
        }
        
        return $title;
    }

    public function add_title_override() {
        $category_slug = get_query_var( 'wcfm_vendor_category' );
        
        if ( ! empty( $category_slug ) ) {
            // Récupérer toutes les catégories
            $categories_data = $this->get_all_categories_with_vendors();
            
            // Trouver le label de la catégorie
            $category_label = isset( $categories_data[ $category_slug ] )
                ? $categories_data[ $category_slug ]['label']
                : ucfirst( str_replace( array( '-', '_' ), ' ', $category_slug ) );
            
            // Override le titre via JavaScript en dernier recours
            ?>
            <script type="text/javascript">
                document.title = <?php echo json_encode( sprintf( __( 'Rayon - %s - %s', 'wcfm-vendor-categories' ), $category_label, get_bloginfo( 'name' ) ) ); ?>;
            </script>
            <?php
        }
    }

    private function check_dependencies() {
        return class_exists( 'WooCommerce' ) && class_exists( 'WCFM' ) && class_exists( 'WCFMmp' );
    }

    public function dependencies_notice() {
        ?>
        <div class="notice notice-error">
            <p><?php esc_html_e( 'WCFM Vendor Categories Shortcodes nécessite WooCommerce, WCFM Frontend Manager et WCFM Marketplace pour fonctionner.', 'wcfm-vendor-categories' ); ?></p>
        </div>
        <?php
    }

    public function categories_list_shortcode( $atts ) {
        $atts = shortcode_atts(
            array(
                'display'    => 'grid',
                'columns'    => '4',
                'show_count' => 'true',
                'show_empty' => 'false',
                'limit'      => '-1',
                'orderby'    => 'name',
                'order'      => 'ASC',
            ),
            $atts,
            'wcfm_categories_list'
        );

        $categories_data = $this->get_all_categories_with_vendors();

        if ( empty( $categories_data ) ) {
            return '<p>' . esc_html__( 'Aucune catégorie trouvée.', 'wcfm-vendor-categories' ) . '</p>';
        }

        // Filtrer les catégories vides si nécessaire
        if ( 'false' === $atts['show_empty'] ) {
            $categories_data = array_filter( $categories_data, function( $cat ) {
                return ! empty( $cat['vendors'] );
            });
        }

        // Trier les catégories
        $categories_data = $this->sort_categories( $categories_data, $atts['orderby'], $atts['order'] );

        // Limiter le nombre de catégories
        if ( $atts['limit'] !== '-1' && intval( $atts['limit'] ) > 0 ) {
            $categories_data = array_slice( $categories_data, 0, intval( $atts['limit'] ) );
        }

        $is_carousel = $atts['display'] === 'carousel';
        $columns = intval( $atts['columns'] );
        if ( $columns < 1 || $columns > 6 ) {
            $columns = 4; // Valeur par défaut
        }

        $display_class = $is_carousel ? 'wcfm-categories-carousel swiper' : 'wcfm-categories-grid';
        $wrapper_class = $is_carousel ? 'swiper-wrapper' : '';
        $item_class = $is_carousel ? 'swiper-slide' : '';

        ob_start();
        ?>
        <div class="wcfm-categories-list" data-display="<?php echo esc_attr( $atts['display'] ); ?>" data-columns="<?php echo esc_attr( $columns ); ?>">
            <div class="<?php echo esc_attr( $display_class ); ?>" id="wcfm-carousel-<?php echo uniqid(); ?>" data-columns="<?php echo esc_attr( $columns ); ?>">
                <?php if ( $is_carousel ) : ?>
                    <div class="<?php echo esc_attr( $wrapper_class ); ?>">
                <?php endif; ?>
                
                    <?php foreach ( $categories_data as $category_slug => $category_data ) : ?>
                        <?php
                        $category_label = $category_data['label'];
                        $category_url   = esc_url( $this->get_category_archive_url( $category_slug ) );
                        $category_count = ! empty( $category_data['vendors'] ) ? count( $category_data['vendors'] ) : 0;
                        ?>

                        <a class="wcfm-category-card <?php echo esc_attr( $item_class ); ?>" href="<?php echo $category_url; ?>" data-category-slug="<?php echo esc_attr( $category_slug ); ?>">
                            <?php if ( 'true' === $atts['show_count'] ) : ?>
                                <span class="wcfm-category-count" aria-label="<?php echo esc_attr( sprintf( _n( '%d boutique', '%d boutiques', $category_count, 'wcfm-vendor-categories' ), $category_count ) ); ?>">
                                    <?php echo intval( $category_count ); ?>
                                </span>
                            <?php endif; ?>
                            <span class="wcfm-category-name"><?php echo esc_html( $category_label ); ?></span>
                            <span class="wcfm-category-icon" aria-hidden="true">&rarr;</span>
                        </a>
                    <?php endforeach; ?>
                
                <?php if ( $is_carousel ) : ?>
                    </div>
                <?php endif; ?>
                
                <?php if ( $is_carousel ) : ?>
                    <!-- Navigation -->
                    <div class="swiper-button-prev"></div>
                    <div class="swiper-button-next"></div>
                    
                    <!-- Pagination -->
                    <div class="swiper-pagination"></div>
                <?php endif; ?>
            </div>
        </div>
        <?php
        return ob_get_clean();
    }

    private function sort_categories( $categories, $orderby, $order ) {
        switch ( $orderby ) {
            case 'count':
                uasort( $categories, function( $a, $b ) use ( $order ) {
                    $count_a = count( $a['vendors'] );
                    $count_b = count( $b['vendors'] );
                    $result = $count_a - $count_b;
                    return $order === 'DESC' ? -$result : $result;
                });
                break;
            
            case 'random':
                $keys = array_keys( $categories );
                shuffle( $keys );
                $shuffled = array();
                foreach ( $keys as $key ) {
                    $shuffled[ $key ] = $categories[ $key ];
                }
                $categories = $shuffled;
                break;
            
            case 'name':
            default:
                uasort( $categories, function( $a, $b ) use ( $order ) {
                    $result = strcasecmp( $a['label'], $b['label'] );
                    return $order === 'DESC' ? -$result : $result;
                });
                break;
        }
        
        return $categories;
    }

    public function conditional_menu_link_shortcode( $atts ) {
        // Récupérer les options configurées
        $guest_text = get_option( 'wcfm_vc_menu_guest_text', __( 'Devenir vendeur', 'wcfm-vendor-categories' ) );
        $guest_url = get_option( 'wcfm_vc_menu_guest_url', home_url( '/register/' ) );
        $vendor_text = get_option( 'wcfm_vc_menu_vendor_text', __( 'Mon tableau de bord', 'wcfm-vendor-categories' ) );
        $vendor_url = get_option( 'wcfm_vc_menu_vendor_url', home_url( '/my-account/' ) );
        
        // Vérifier si l'utilisateur est connecté et est un Store Vendor
        $is_vendor = false;
        if ( is_user_logged_in() ) {
            $current_user = wp_get_current_user();
            $is_vendor = in_array( 'wcfm_vendor', (array) $current_user->roles, true );
        }
        
        // Déterminer le texte et le lien à afficher
        $text = $is_vendor ? $vendor_text : $guest_text;
        $url = $is_vendor ? $vendor_url : $guest_url;
        
        // Retourner le lien HTML
        return sprintf(
            '<a href="%s" class="wcfm-conditional-menu-link %s">%s</a>',
            esc_url( $url ),
            $is_vendor ? 'wcfm-vendor-link' : 'wcfm-guest-link',
            esc_html( $text )
        );
    }

    public function category_stores_shortcode( $atts ) {
        $plugin_enabled = get_option( 'wcfm_vendor_categories_enabled', '1' );
        $category_slug = get_query_var( 'wcfm_vendor_category' );

        // Si le plugin est désactivé, ne rien faire
        if ( $plugin_enabled !== '1' ) {
            return '<div class="wcfm-vc-disabled-notice"><p>' . esc_html__( 'La fonctionnalité est actuellement désactivée. Activez-la dans les réglages du plugin.', 'wcfm-vendor-categories' ) . '</p></div>';
        }

        // Si pas de catégorie dans l'URL, rediriger vers /vendors
        if ( empty( $category_slug ) ) {
            wp_redirect( home_url( '/vendors/' ) );
            exit;
        }

        // Récupérer les données de la catégorie
        $category_data = $this->get_category_data_by_slug( $category_slug );

        // Si la catégorie n'existe pas, retourner une 404
        if ( empty( $category_data ) || empty( $category_data['label'] ) ) {
            global $wp_query;
            $wp_query->set_404();
            status_header( 404 );
            get_template_part( 404 );
            exit;
        }

        $vendors = isset( $category_data['vendors'] ) ? $category_data['vendors'] : array();
        $label   = $category_data['label'];

        ob_start();
        ?>
        <div class="wcfm-category-archive">
            <header class="wcfm-category-archive__header">
                <h1><?php printf( esc_html__( 'Boutiques : %s', 'wcfm-vendor-categories' ), esc_html( $label ) ); ?></h1>
                <span class="wcfm-category-archive__count">
                    <?php
                    printf(
                        esc_html( _n( '%d boutique', '%d boutiques', count( $vendors ), 'wcfm-vendor-categories' ) ),
                        count( $vendors )
                    );
                    ?>
                </span>
            </header>

            <?php if ( empty( $vendors ) ) : ?>
                <p class="wcfm-category-archive__empty"><?php esc_html_e( 'Aucune boutique n\'est associée à cette catégorie pour le moment.', 'wcfm-vendor-categories' ); ?></p>
            <?php else : ?>
                <div class="wcfm-vendors-grid">
                    <?php foreach ( $vendors as $vendor ) : ?>
                        <?php
                        $banner_style = '';
                        if ( ! empty( $vendor['store_banner'] ) ) {
                            $banner_style = ' style="background-image: url(' . esc_url( $vendor['store_banner'] ) . ');"';
                        }
                        ?>
                        <article class="wcfm-vendor-card"<?php echo $banner_style; ?>>
                            <div class="wcfm-vendor-card-content">
                                <div class="wcfm-vendor-avatar">
                                    <?php if ( ! empty( $vendor['store_logo'] ) ) : ?>
                                        <img src="<?php echo esc_url( $vendor['store_logo'] ); ?>" alt="<?php echo esc_attr( $vendor['store_name'] ); ?>" />
                                    <?php else : ?>
                                        <?php echo get_avatar( $vendor['user_id'], 80 ); ?>
                                    <?php endif; ?>
                                </div>
                                <h2 class="wcfm-vendor-name">
                                    <?php if ( ! empty( $vendor['store_url'] ) ) : ?>
                                        <a href="<?php echo esc_url( $vendor['store_url'] ); ?>"><?php echo esc_html( $vendor['store_name'] ); ?></a>
                                    <?php else : ?>
                                        <?php echo esc_html( $vendor['store_name'] ); ?>
                                    <?php endif; ?>
                                </h2>
                                <?php if ( ! empty( $vendor['description'] ) ) : ?>
                                    <p class="wcfm-vendor-description"><?php echo esc_html( wp_trim_words( $vendor['description'], 25 ) ); ?></p>
                                <?php endif; ?>
                                <?php if ( ! empty( $vendor['address'] ) ) : ?>
                                    <p class="wcfm-vendor-location">
                                        <span class="dashicons dashicons-location"></span>
                                        <?php echo esc_html( $vendor['address'] ); ?>
                                    </p>
                                <?php endif; ?>
                                <?php if ( ! empty( $vendor['store_url'] ) ) : ?>
                                    <a class="wcfm-visit-store-btn" href="<?php echo esc_url( $vendor['store_url'] ); ?>">
                                        <?php esc_html_e( 'Visiter la boutique', 'wcfm-vendor-categories' ); ?>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
        <?php
        return ob_get_clean();
    }

    private function get_all_categories_with_vendors() {
        global $wpdb;

        // Récupérer uniquement les utilisateurs avec le rôle "wcfm_vendor" (Store Vendor)
        $vendors_data = $wpdb->get_results(
            "
            SELECT DISTINCT u.ID, u.display_name, um1.meta_value AS custom_infos, um2.meta_value AS store_name, um3.meta_value AS disable_vendor
            FROM {$wpdb->users} u
            INNER JOIN {$wpdb->usermeta} um ON u.ID = um.user_id AND um.meta_key = 'wcfm_membership' AND um.meta_value != ''
            INNER JOIN {$wpdb->usermeta} um_role ON u.ID = um_role.user_id AND um_role.meta_key = '{$wpdb->prefix}capabilities' AND um_role.meta_value LIKE '%wcfm_vendor%'
            LEFT JOIN {$wpdb->usermeta} um1 ON u.ID = um1.user_id AND um1.meta_key = 'wcfmvm_custom_infos'
            LEFT JOIN {$wpdb->usermeta} um2 ON u.ID = um2.user_id AND um2.meta_key = 'store_name'
            LEFT JOIN {$wpdb->usermeta} um3 ON u.ID = um3.user_id AND um3.meta_key = '_disable_vendor'
            WHERE (um3.meta_value IS NULL OR um3.meta_value = '')
        "
        );

        $categories_list = array();

        foreach ( (array) $vendors_data as $vendor_data ) {
            // Ignorer les vendeurs désactivés
            if ( ! empty( $vendor_data->disable_vendor ) ) {
                continue;
            }

            if ( empty( $vendor_data->custom_infos ) ) {
                continue;
            }

            $custom_infos = maybe_unserialize( $vendor_data->custom_infos );
            if ( ! is_array( $custom_infos ) ) {
                continue;
            }

            $categories = isset( $custom_infos[ $this->get_categories_field_name() ] ) ? $custom_infos[ $this->get_categories_field_name() ] : '';

            if ( empty( $categories ) ) {
                continue;
            }

            $categories_array = is_array( $categories ) ? $categories : explode( ',', $categories );
            $categories_array = array_map( 'trim', $categories_array );

            foreach ( $categories_array as $category ) {
                if ( empty( $category ) ) {
                    continue;
                }

                $category_slug = sanitize_title( $category );

                if ( ! isset( $categories_list[ $category_slug ] ) ) {
                    $categories_list[ $category_slug ] = array(
                        'label'   => $category,
                        'vendors' => array(),
                    );
                }

                $vendor_info = $this->get_vendor_info( $vendor_data->ID );
                if ( $vendor_info ) {
                    $categories_list[ $category_slug ]['vendors'][] = $vendor_info;
                    $categories_list[ $category_slug ]['label']     = $category;
                }
            }
        }

        if ( ! empty( $categories_list ) ) {
            uasort(
                $categories_list,
                function ( $a, $b ) {
                    return strcasecmp( $a['label'], $b['label'] );
                }
            );
        }

        return $categories_list;
    }

    private function get_vendor_info( $user_id ) {
        // Vérifier si l'utilisateur a le rôle "Store Vendor" (wcfm_vendor)
        if ( ! function_exists( 'wcfm_is_vendor' ) || ! wcfm_is_vendor( $user_id ) ) {
            return false;
        }

        // Vérifier si le vendeur est désactivé
        $disable_vendor = get_user_meta( $user_id, '_disable_vendor', true );
        if ( ! empty( $disable_vendor ) ) {
            return false;
        }

        // Vérifier si la boutique est hors ligne
        $is_store_offline = get_user_meta( $user_id, '_wcfm_store_offline', true );
        if ( ! empty( $is_store_offline ) ) {
            return false;
        }

        $store_name = get_user_meta( $user_id, 'store_name', true );
        if ( empty( $store_name ) ) {
            $store_name = get_user_meta( $user_id, 'display_name', true );
        }

        $store_url   = function_exists( 'wcfmmp_get_store_url' ) ? wcfmmp_get_store_url( $user_id ) : '';
        $description = get_user_meta( $user_id, 'description', true );
        $address     = get_user_meta( $user_id, '_wcfm_store_address', true );

        // Récupérer le logo de la boutique via la fonction WCFM native
        $store_logo_url = '';
        if ( function_exists( 'wcfm_get_vendor_store_logo_by_vendor' ) ) {
            $store_logo_url = wcfm_get_vendor_store_logo_by_vendor( $user_id );
        }

        // Récupérer la bannière de la boutique pour les listes via get_list_banner()
        $store_banner_url = '';
        if ( function_exists( 'wcfmmp_get_store' ) ) {
            $store_user = wcfmmp_get_store( $user_id );
            if ( $store_user ) {
                // Utiliser get_list_banner() pour les listes de boutiques
                $banner = $store_user->get_list_banner();
                if ( ! empty( $banner ) ) {
                    $store_banner_url = $banner;
                } else {
                    // Bannière par défaut si aucune n'est définie
                    global $WCFMmp;
                    if ( isset( $WCFMmp->wcfmmp_marketplace_options['store_list_default_banner'] ) && ! empty( $WCFMmp->wcfmmp_marketplace_options['store_list_default_banner'] ) && function_exists( 'wcfm_get_attachment_url' ) ) {
                        $store_banner_url = wcfm_get_attachment_url( $WCFMmp->wcfmmp_marketplace_options['store_list_default_banner'] );
                    }
                }
            }
        }

        return array(
            'user_id'          => $user_id,
            'store_name'       => $store_name,
            'store_url'        => $store_url,
            'description'      => $description,
            'address'          => $address,
            'store_logo'       => $store_logo_url,
            'store_banner'     => $store_banner_url,
        );
    }

    public function get_category_data_by_slug( $slug ) {
        $categories = $this->get_all_categories_with_vendors();

        if ( isset( $categories[ $slug ] ) ) {
            return $categories[ $slug ];
        }

        foreach ( $categories as $category_slug => $category_data ) {
            if ( $category_slug === sanitize_title( $slug ) ) {
                return $category_data;
            }
        }

        return array();
    }

    public function render_category_archive( $category_slug ) {
        $data = $this->get_category_data_by_slug( $category_slug );

        $vendors = isset( $data['vendors'] ) ? $data['vendors'] : array();
        $label   = isset( $data['label'] ) ? $data['label'] : $category_slug;

        ob_start();
        ?>
        <div class="wcfm-category-archive">
            <header class="wcfm-category-archive__header">
                <h1><?php printf( esc_html__( 'Boutiques : %s', 'wcfm-vendor-categories' ), esc_html( $label ) ); ?></h1>
                <span class="wcfm-category-archive__count">
                    <?php
                    printf(
                        esc_html( _n( '%d boutique', '%d boutiques', count( $vendors ), 'wcfm-vendor-categories' ) ),
                        count( $vendors )
                    );
                    ?>
                </span>
            </header>

            <?php if ( empty( $vendors ) ) : ?>
                <p class="wcfm-category-archive__empty"><?php esc_html_e( 'Aucune boutique n’est associée à cette catégorie pour le moment.', 'wcfm-vendor-categories' ); ?></p>
            <?php else : ?>
                <div class="wcfm-vendors-grid">
                    <?php foreach ( $vendors as $vendor ) : ?>
                        <article class="wcfm-vendor-card">
                            <div class="wcfm-vendor-avatar">
                                <?php echo get_avatar( $vendor['user_id'], 80 ); ?>
                            </div>
                            <div class="wcfm-vendor-info">
                                <h2 class="wcfm-vendor-name">
                                    <?php if ( ! empty( $vendor['store_url'] ) ) : ?>
                                        <a href="<?php echo esc_url( $vendor['store_url'] ); ?>"><?php echo esc_html( $vendor['store_name'] ); ?></a>
                                    <?php else : ?>
                                        <?php echo esc_html( $vendor['store_name'] ); ?>
                                    <?php endif; ?>
                                </h2>
                                <?php if ( ! empty( $vendor['description'] ) ) : ?>
                                    <p class="wcfm-vendor-description"><?php echo esc_html( wp_trim_words( $vendor['description'], 25 ) ); ?></p>
                                <?php endif; ?>
                                <?php if ( ! empty( $vendor['address'] ) ) : ?>
                                    <p class="wcfm-vendor-location">
                                        <span class="dashicons dashicons-location"></span>
                                        <?php echo esc_html( $vendor['address'] ); ?>
                                    </p>
                                <?php endif; ?>
                                <?php if ( ! empty( $vendor['store_url'] ) ) : ?>
                                    <a class="wcfm-visit-store-btn" href="<?php echo esc_url( $vendor['store_url'] ); ?>">
                                        <?php esc_html_e( 'Visiter la boutique', 'wcfm-vendor-categories' ); ?>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
        <?php
        return ob_get_clean();
    }

    public function get_category_archive_url( $slug ) {
        $base = $this->get_category_base();
        return home_url( trailingslashit( $base ) . $slug . '/' );
    }

    public function enqueue_styles() {
        wp_enqueue_style(
            'wcfm-vendor-categories-styles',
            WCFM_VENDOR_CATEGORIES_PLUGIN_URL . 'assets/css/styles.css',
            array(),
            WCFM_VENDOR_CATEGORIES_VERSION
        );

        // Ajouter les styles personnalisés
        $custom_css = $this->generate_custom_css();
        if ( ! empty( $custom_css ) ) {
            wp_add_inline_style( 'wcfm-vendor-categories-styles', $custom_css );
        }

        // Enqueue Swiper pour le carousel
        wp_enqueue_style(
            'swiper-css',
            'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css',
            array(),
            '11.0.0'
        );

        wp_enqueue_script(
            'swiper-js',
            'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js',
            array(),
            '11.0.0',
            true
        );

        wp_enqueue_script(
            'wcfm-vendor-categories-carousel',
            WCFM_VENDOR_CATEGORIES_PLUGIN_URL . 'assets/js/carousel.js',
            array( 'jquery', 'swiper-js' ),
            WCFM_VENDOR_CATEGORIES_VERSION,
            true
        );
    }

    private function generate_custom_css() {
        $defaults = $this->get_default_styles();
        
        $css = '';

        // Catégories
        $category_bg = get_option( 'wcfm_vc_category_bg_color', $defaults['category_bg_color'] );
        $category_text = get_option( 'wcfm_vc_category_text_color', $defaults['category_text_color'] );
        $category_hover = get_option( 'wcfm_vc_category_hover_color', $defaults['category_hover_color'] );
        $category_border = get_option( 'wcfm_vc_category_border_color', $defaults['category_border_color'] );
        $category_badge = get_option( 'wcfm_vc_category_badge_bg', $defaults['category_badge_bg'] );
        $category_padding = get_option( 'wcfm_vc_category_card_padding', $defaults['category_card_padding'] );
        $category_gap = get_option( 'wcfm_vc_category_grid_gap', $defaults['category_grid_gap'] );
        $category_border_radius = get_option( 'wcfm_vc_category_border_radius', $defaults['category_border_radius'] );

        // Boutiques
        $store_bg = get_option( 'wcfm_vc_store_card_bg', $defaults['store_card_bg'] );
        $store_border = get_option( 'wcfm_vc_store_card_border', $defaults['store_card_border'] );
        $store_button_bg = get_option( 'wcfm_vc_store_button_bg', $defaults['store_button_bg'] );
        $store_button_text = get_option( 'wcfm_vc_store_button_text', $defaults['store_button_text'] );
        $store_padding = get_option( 'wcfm_vc_store_card_padding', $defaults['store_card_padding'] );
        $store_gap = get_option( 'wcfm_vc_store_grid_gap', $defaults['store_grid_gap'] );
        $store_border_radius = get_option( 'wcfm_vc_store_border_radius', $defaults['store_border_radius'] );
        $store_title_color = get_option( 'wcfm_vc_store_title_color', $defaults['store_title_color'] );
        $store_text_color = get_option( 'wcfm_vc_store_text_color', $defaults['store_text_color'] );

        $css .= "
        .wcfm-category-card {
            background: {$category_bg} !important;
            color: {$category_text} !important;
            border-color: {$category_border} !important;
            padding: {$category_padding} !important;
            border-radius: {$category_border_radius} !important;
        }
        
        .wcfm-category-name {
            color: {$category_text} !important;
        }
        
        .wcfm-category-card:hover {
            border-color: {$category_hover} !important;
        }
        
        .wcfm-category-card:hover .wcfm-category-name {
            color: {$category_hover} !important;
        }
        
        .wcfm-category-count {
            background: {$category_badge} !important;
        }
        
        .wcfm-categories-grid {
            gap: {$category_gap} !important;
        }
        
        .wcfm-vendor-card {
            background: {$store_bg} !important;
            border-color: {$store_border} !important;
            padding: {$store_padding} !important;
            border-radius: {$store_border_radius} !important;
        }
        
        .wcfm-vendors-grid {
            gap: {$store_gap} !important;
        }
        
        .wcfm-vendor-name,
        .wcfm-vendor-name a {
            color: {$store_title_color} !important;
        }
        
        .wcfm-vendor-description,
        .wcfm-vendor-location {
            color: {$store_text_color} !important;
        }
        
        .wcfm-visit-store-btn {
            background: {$store_button_bg} !important;
            color: {$store_button_text} !important;
        }
        ";

        return $css;
    }

    public function add_admin_menu() {
        add_menu_page(
            __( 'WCFM Vendor Categories', 'wcfm-vendor-categories' ),
            __( 'Vendor Categories', 'wcfm-vendor-categories' ),
            'manage_options',
            'wcfm-vendor-categories',
            array( $this, 'admin_page' ),
            'dashicons-tag',
            56
        );
    }

    public function add_plugin_action_links( $links ) {
        $settings_link = sprintf(
            '<a href="%s">%s</a>',
            admin_url( 'admin.php?page=wcfm-vendor-categories' ),
            __( 'Réglages', 'wcfm-vendor-categories' )
        );

        $docs_link = sprintf(
            '<a href="%s" target="_blank" style="color: #2271b1; font-weight: 600;">%s</a>',
            admin_url( 'admin.php?page=wcfm-vendor-categories&tab=shortcodes' ),
            __( 'Documentation', 'wcfm-vendor-categories' )
        );

        array_unshift( $links, $docs_link );
        array_unshift( $links, $settings_link );

        return $links;
    }

    public function enqueue_admin_scripts( $hook ) {
        if ( 'toplevel_page_wcfm-vendor-categories' !== $hook ) {
            return;
        }

        // WordPress Color Picker
        wp_enqueue_style( 'wp-color-picker' );

        wp_enqueue_style(
            'wcfm-vendor-categories-admin',
            WCFM_VENDOR_CATEGORIES_PLUGIN_URL . 'assets/css/admin-styles.css',
            array(),
            WCFM_VENDOR_CATEGORIES_VERSION
        );

        wp_enqueue_script(
            'wcfm-vendor-categories-admin',
            WCFM_VENDOR_CATEGORIES_PLUGIN_URL . 'assets/js/admin-scripts.js',
            array( 'jquery', 'wp-color-picker' ),
            WCFM_VENDOR_CATEGORIES_VERSION,
            true
        );

        wp_localize_script(
            'wcfm-vendor-categories-admin',
            'wcfmVendorCategoriesAdmin',
            array(
                'copiedText' => __( 'Copié !', 'wcfm-vendor-categories' ),
            )
        );
    }

    public function admin_page() {
        // Traitement du formulaire
        if ( isset( $_POST['wcfm_vc_save_settings'] ) && check_admin_referer( 'wcfm_vendor_categories_save' ) ) {
            $this->save_settings();
            echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__( 'Paramètres enregistrés avec succès !', 'wcfm-vendor-categories' ) . '</p></div>';
        }

        $current_tab = isset( $_GET['tab'] ) ? sanitize_text_field( $_GET['tab'] ) : 'configuration';
        ?>
        <div class="wrap wcfm-vc-admin-wrap">
            <h1>
                <span class="dashicons dashicons-tag"></span>
                <?php esc_html_e( 'WCFM Vendor Categories', 'wcfm-vendor-categories' ); ?>
            </h1>
            
            <nav class="nav-tab-wrapper">
                <a href="?page=wcfm-vendor-categories&tab=configuration" class="nav-tab <?php echo $current_tab === 'configuration' ? 'nav-tab-active' : ''; ?>">
                    <span class="dashicons dashicons-admin-settings"></span>
                    <?php esc_html_e( 'Configuration', 'wcfm-vendor-categories' ); ?>
                </a>
                <a href="?page=wcfm-vendor-categories&tab=shortcodes" class="nav-tab <?php echo $current_tab === 'shortcodes' ? 'nav-tab-active' : ''; ?>">
                    <span class="dashicons dashicons-shortcode"></span>
                    <?php esc_html_e( 'Shortcodes', 'wcfm-vendor-categories' ); ?>
                </a>
                <a href="?page=wcfm-vendor-categories&tab=menu" class="nav-tab <?php echo $current_tab === 'menu' ? 'nav-tab-active' : ''; ?>">
                    <span class="dashicons dashicons-menu"></span>
                    <?php esc_html_e( 'Menu conditionnel', 'wcfm-vendor-categories' ); ?>
                </a>
                <a href="?page=wcfm-vendor-categories&tab=styles" class="nav-tab <?php echo $current_tab === 'styles' ? 'nav-tab-active' : ''; ?>">
                    <span class="dashicons dashicons-art"></span>
                    <?php esc_html_e( 'Styles', 'wcfm-vendor-categories' ); ?>
                </a>
            </nav>

            <div class="wcfm-vc-tab-content">
                <?php
                switch ( $current_tab ) {
                    case 'configuration':
                        $this->render_configuration_tab();
                        break;
                    case 'shortcodes':
                        $this->render_shortcodes_tab();
                        break;
                    case 'menu':
                        $this->render_menu_tab();
                        break;
                    case 'styles':
                        $this->render_styles_tab();
                        break;
                }
                ?>
            </div>
        </div>
        <?php
    }

    private function save_settings() {
        if ( isset( $_POST['categories_field_name'] ) ) {
            update_option( 'wcfm_vendor_categories_field_name', sanitize_text_field( $_POST['categories_field_name'] ) );
        }

        if ( isset( $_POST['categories_base_slug'] ) ) {
            $base_slug = sanitize_title( $_POST['categories_base_slug'] );
            if ( ! empty( $base_slug ) && $base_slug !== $this->get_category_base() ) {
                update_option( 'wcfm_vendor_categories_base', $base_slug );
                $this->register_routes();
                flush_rewrite_rules();
            }
        }

        if ( isset( $_POST['plugin_enabled'] ) ) {
            update_option( 'wcfm_vendor_categories_enabled', '1' );
        } else {
            update_option( 'wcfm_vendor_categories_enabled', '0' );
        }

        // Sauvegarder les paramètres du menu conditionnel
        if ( isset( $_POST['menu_guest_text'] ) ) {
            update_option( 'wcfm_vc_menu_guest_text', sanitize_text_field( $_POST['menu_guest_text'] ) );
        }
        if ( isset( $_POST['menu_guest_url'] ) ) {
            update_option( 'wcfm_vc_menu_guest_url', esc_url_raw( $_POST['menu_guest_url'] ) );
        }
        if ( isset( $_POST['menu_vendor_text'] ) ) {
            update_option( 'wcfm_vc_menu_vendor_text', sanitize_text_field( $_POST['menu_vendor_text'] ) );
        }
        if ( isset( $_POST['menu_vendor_url'] ) ) {
            update_option( 'wcfm_vc_menu_vendor_url', esc_url_raw( $_POST['menu_vendor_url'] ) );
        }

        // Sauvegarder les styles
        $style_options = array(
            // Catégories
            'category_bg_color',
            'category_text_color',
            'category_hover_color',
            'category_border_color',
            'category_badge_bg',
            'category_card_padding',
            'category_grid_gap',
            'category_border_radius',
            
            // Boutiques
            'store_card_bg',
            'store_card_border',
            'store_button_bg',
            'store_button_text',
            'store_card_padding',
            'store_grid_gap',
            'store_border_radius',
            'store_title_color',
            'store_text_color',
        );

        foreach ( $style_options as $option ) {
            if ( isset( $_POST[ $option ] ) ) {
                update_option( 'wcfm_vc_' . $option, sanitize_text_field( $_POST[ $option ] ) );
            }
        }
    }

    private function render_configuration_tab() {
        $current_field_name = $this->get_categories_field_name();
        $current_base_slug  = $this->get_category_base();
        $plugin_enabled     = get_option( 'wcfm_vendor_categories_enabled', '1' );
        $available_fields   = $this->get_available_custom_fields();
        ?>
        <form method="post" class="wcfm-vc-form">
            <?php wp_nonce_field( 'wcfm_vendor_categories_save' ); ?>
            
            <div class="wcfm-vc-section">
                <h2><span class="dashicons dashicons-admin-plugins"></span> <?php esc_html_e( 'Activation du plugin', 'wcfm-vendor-categories' ); ?></h2>
                <table class="form-table">
                    <tr>
                        <th scope="row"><?php esc_html_e( 'Activer la fonctionnalité', 'wcfm-vendor-categories' ); ?></th>
                        <td>
                            <label class="wcfm-vc-toggle">
                                <input type="checkbox" name="plugin_enabled" value="1" <?php checked( $plugin_enabled, '1' ); ?> />
                                <span class="wcfm-vc-toggle-slider"></span>
                            </label>
                            <p class="description">
                                <?php esc_html_e( 'Désactivez temporairement pour modifier la page /vendor-category/ sans redirection automatique.', 'wcfm-vendor-categories' ); ?>
                            </p>
                        </td>
                    </tr>
                </table>
            </div>

            <div class="wcfm-vc-section">
                <h2><span class="dashicons dashicons-admin-settings"></span> <?php esc_html_e( 'Paramètres généraux', 'wcfm-vendor-categories' ); ?></h2>
                <table class="form-table">
                    <tr>
                        <th scope="row"><?php esc_html_e( 'Nom du custom field de catégories', 'wcfm-vendor-categories' ); ?></th>
                        <td>
                            <select name="categories_field_name" class="regular-text">
                                <?php foreach ( $available_fields as $field ) : ?>
                                    <option value="<?php echo esc_attr( $field['name'] ); ?>" <?php selected( $current_field_name, $field['name'] ); ?>>
                                        <?php echo esc_html( $field['label'] ) . ' (' . esc_html( $field['name'] ) . ')'; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <p class="description">
                                <?php esc_html_e( 'Sélectionnez le custom field multiselect utilisé par vos vendeurs pour catégoriser leurs boutiques.', 'wcfm-vendor-categories' ); ?>
                            </p>
                        </td>
                    </tr>

                    <tr>
                        <th scope="row"><?php esc_html_e( 'Slug des URLs catégories', 'wcfm-vendor-categories' ); ?></th>
                        <td>
                            <input type="text" class="regular-text" name="categories_base_slug" value="<?php echo esc_attr( $current_base_slug ); ?>" />
                            <p class="description">
                                <?php esc_html_e( 'Définit la base des URLs (exemple : vendor-category). Pensez à ré-enregistrer les permaliens après modification.', 'wcfm-vendor-categories' ); ?>
                            </p>
                        </td>
                    </tr>
                </table>
            </div>

            <div class="wcfm-vc-section">
                <h2><span class="dashicons dashicons-list-view"></span> <?php esc_html_e( 'Custom fields détectés', 'wcfm-vendor-categories' ); ?></h2>
                <table class="wp-list-table widefat striped">
                    <thead>
                        <tr>
                            <th><?php esc_html_e( 'Label', 'wcfm-vendor-categories' ); ?></th>
                            <th><?php esc_html_e( 'Nom du champ', 'wcfm-vendor-categories' ); ?></th>
                            <th><?php esc_html_e( 'Type', 'wcfm-vendor-categories' ); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ( $available_fields as $field ) : ?>
                            <tr>
                                <td><strong><?php echo esc_html( $field['label'] ); ?></strong></td>
                                <td><code><?php echo esc_html( $field['name'] ); ?></code></td>
                                <td><?php echo esc_html( $field['type'] ); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <p class="submit">
                <button type="submit" name="wcfm_vc_save_settings" class="button button-primary button-large">
                    <span class="dashicons dashicons-yes"></span>
                    <?php esc_html_e( 'Enregistrer les modifications', 'wcfm-vendor-categories' ); ?>
                </button>
            </p>
        </form>
        <?php
    }

    private function render_shortcodes_tab() {
        ?>
        <div class="wcfm-vc-shortcodes-grid">
            <!-- Shortcode 1: Liste des catégories -->
            <div class="wcfm-vc-shortcode-card">
                <h2><span class="dashicons dashicons-grid-view"></span> <?php esc_html_e( 'Liste des catégories', 'wcfm-vendor-categories' ); ?></h2>
                <p class="description"><?php esc_html_e( 'Affiche une grille ou un carousel des catégories de boutiques.', 'wcfm-vendor-categories' ); ?></p>
                
                <div class="shortcode-example">
                    <code id="shortcode-1">[wcfm_categories_list]</code>
                    <button class="button button-small wcfm-copy-btn" data-clipboard-target="#shortcode-1">
                        <span class="dashicons dashicons-clipboard"></span> <?php esc_html_e( 'Copier', 'wcfm-vendor-categories' ); ?>
                    </button>
                </div>

                <h3><?php esc_html_e( 'Paramètres disponibles', 'wcfm-vendor-categories' ); ?></h3>
                
                <table class="wcfm-vc-params-table">
                    <tr>
                        <td><code>display</code></td>
                        <td><?php esc_html_e( 'Mode d\'affichage : "grid" ou "carousel"', 'wcfm-vendor-categories' ); ?></td>
                        <td><code>grid</code></td>
                    </tr>
                    <tr>
                        <td><code>columns</code></td>
                        <td><?php esc_html_e( 'Nombre de colonnes (1 à 6)', 'wcfm-vendor-categories' ); ?></td>
                        <td><code>4</code></td>
                    </tr>
                    <tr>
                        <td><code>show_count</code></td>
                        <td><?php esc_html_e( 'Afficher le nombre de boutiques', 'wcfm-vendor-categories' ); ?></td>
                        <td><code>true</code></td>
                    </tr>
                    <tr>
                        <td><code>show_empty</code></td>
                        <td><?php esc_html_e( 'Afficher les catégories vides', 'wcfm-vendor-categories' ); ?></td>
                        <td><code>false</code></td>
                    </tr>
                    <tr>
                        <td><code>limit</code></td>
                        <td><?php esc_html_e( 'Nombre max de catégories à afficher', 'wcfm-vendor-categories' ); ?></td>
                        <td><code>-1</code></td>
                    </tr>
                    <tr>
                        <td><code>orderby</code></td>
                        <td><?php esc_html_e( 'Tri : "name", "count", "random"', 'wcfm-vendor-categories' ); ?></td>
                        <td><code>name</code></td>
                    </tr>
                    <tr>
                        <td><code>order</code></td>
                        <td><?php esc_html_e( 'Ordre : "ASC" ou "DESC"', 'wcfm-vendor-categories' ); ?></td>
                        <td><code>ASC</code></td>
                    </tr>
                </table>

                <h4><?php esc_html_e( 'Exemples', 'wcfm-vendor-categories' ); ?></h4>
                <div class="shortcode-example">
                    <code id="shortcode-1a">[wcfm_categories_list display="carousel" columns="3" limit="6"]</code>
                    <button class="button button-small wcfm-copy-btn" data-clipboard-target="#shortcode-1a">
                        <span class="dashicons dashicons-clipboard"></span> <?php esc_html_e( 'Copier', 'wcfm-vendor-categories' ); ?>
                    </button>
                </div>
                <div class="shortcode-example">
                    <code id="shortcode-1b">[wcfm_categories_list display="grid" columns="5" orderby="count" order="DESC"]</code>
                    <button class="button button-small wcfm-copy-btn" data-clipboard-target="#shortcode-1b">
                        <span class="dashicons dashicons-clipboard"></span> <?php esc_html_e( 'Copier', 'wcfm-vendor-categories' ); ?>
                    </button>
                </div>
                <div class="shortcode-example">
                    <code id="shortcode-1c">[wcfm_categories_list display="carousel" columns="6" limit="12" orderby="random"]</code>
                    <button class="button button-small wcfm-copy-btn" data-clipboard-target="#shortcode-1c">
                        <span class="dashicons dashicons-clipboard"></span> <?php esc_html_e( 'Copier', 'wcfm-vendor-categories' ); ?>
                    </button>
                </div>
            </div>

            <!-- Shortcode 2: Boutiques par catégorie -->
            <div class="wcfm-vc-shortcode-card">
                <h2><span class="dashicons dashicons-store"></span> <?php esc_html_e( 'Boutiques par catégorie', 'wcfm-vendor-categories' ); ?></h2>
                <p class="description"><?php esc_html_e( 'Affiche les boutiques filtrées par catégorie selon l\'URL visitée.', 'wcfm-vendor-categories' ); ?></p>
                
                <div class="shortcode-example">
                    <code id="shortcode-2">[wcfm_category_stores]</code>
                    <button class="button button-small wcfm-copy-btn" data-clipboard-target="#shortcode-2">
                        <span class="dashicons dashicons-clipboard"></span> <?php esc_html_e( 'Copier', 'wcfm-vendor-categories' ); ?>
                    </button>
                </div>

                <div class="wcfm-vc-info-box">
                    <span class="dashicons dashicons-info"></span>
                    <div>
                        <strong><?php esc_html_e( 'Comment ça fonctionne ?', 'wcfm-vendor-categories' ); ?></strong>
                        <ul>
                            <li><code>/vendor-category/</code> → <?php esc_html_e( 'Redirige vers /vendors', 'wcfm-vendor-categories' ); ?></li>
                            <li><code>/vendor-category/Electronics/</code> → <?php esc_html_e( 'Affiche les boutiques "Electronics"', 'wcfm-vendor-categories' ); ?></li>
                            <li><code>/vendor-category/Inexistante/</code> → <?php esc_html_e( 'Erreur 404', 'wcfm-vendor-categories' ); ?></li>
                        </ul>
                        <p class="description"><?php esc_html_e( 'Le template PHP se charge automatiquement de l\'affichage. Vous n\'avez normalement pas besoin d\'utiliser ce shortcode manuellement.', 'wcfm-vendor-categories' ); ?></p>
                    </div>
                </div>
            </div>
        </div>
        <?php
    }

    private function render_menu_tab() {
        $guest_text = get_option( 'wcfm_vc_menu_guest_text', __( 'Devenir vendeur', 'wcfm-vendor-categories' ) );
        $guest_url = get_option( 'wcfm_vc_menu_guest_url', home_url( '/register/' ) );
        $vendor_text = get_option( 'wcfm_vc_menu_vendor_text', __( 'Mon tableau de bord', 'wcfm-vendor-categories' ) );
        $vendor_url = get_option( 'wcfm_vc_menu_vendor_url', home_url( '/my-account/' ) );
        ?>
        <form method="post" class="wcfm-vc-form">
            <?php wp_nonce_field( 'wcfm_vendor_categories_save' ); ?>
            
            <div class="wcfm-vc-section">
                <h2><span class="dashicons dashicons-menu"></span> <?php esc_html_e( 'Configuration du lien de menu conditionnel', 'wcfm-vendor-categories' ); ?></h2>
                <p class="description">
                    <?php esc_html_e( 'Ce shortcode permet d\'afficher un lien différent dans votre menu selon que l\'utilisateur est connecté en tant que vendeur ou non.', 'wcfm-vendor-categories' ); ?>
                </p>

                <div class="wcfm-vc-info-box" style="margin: 20px 0;">
                    <span class="dashicons dashicons-info"></span>
                    <div>
                        <strong><?php esc_html_e( 'Comment l\'utiliser ?', 'wcfm-vendor-categories' ); ?></strong>
                        <ol>
                            <li><?php esc_html_e( 'Configurez les textes et URLs ci-dessous', 'wcfm-vendor-categories' ); ?></li>
                            <li><?php esc_html_e( 'Installez le plugin "Shortcode in Menus"', 'wcfm-vendor-categories' ); ?></li>
                            <li><?php esc_html_e( 'Dans Apparence > Menus, ajoutez un élément "Shortcode"', 'wcfm-vendor-categories' ); ?></li>
                            <li><?php esc_html_e( 'Copiez-collez le shortcode : ', 'wcfm-vendor-categories' ); ?><code>[wcfm_conditional_menu_link]</code></li>
                        </ol>
                    </div>
                </div>
            </div>

            <div class="wcfm-vc-section">
                <h3><?php esc_html_e( 'Pour les visiteurs non connectés', 'wcfm-vendor-categories' ); ?></h3>
                <table class="form-table">
                    <tr>
                        <th scope="row"><?php esc_html_e( 'Texte du lien', 'wcfm-vendor-categories' ); ?></th>
                        <td>
                            <input type="text" name="menu_guest_text" value="<?php echo esc_attr( $guest_text ); ?>" class="regular-text" placeholder="<?php esc_attr_e( 'Devenir vendeur', 'wcfm-vendor-categories' ); ?>" />
                            <p class="description"><?php esc_html_e( 'Le texte affiché pour les visiteurs non connectés', 'wcfm-vendor-categories' ); ?></p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><?php esc_html_e( 'URL de destination', 'wcfm-vendor-categories' ); ?></th>
                        <td>
                            <input type="url" name="menu_guest_url" value="<?php echo esc_url( $guest_url ); ?>" class="regular-text" placeholder="<?php echo esc_url( home_url( '/register/' ) ); ?>" />
                            <p class="description"><?php esc_html_e( 'L\'URL vers laquelle rediriger les visiteurs non connectés', 'wcfm-vendor-categories' ); ?></p>
                        </td>
                    </tr>
                </table>
            </div>

            <div class="wcfm-vc-section">
                <h3><?php esc_html_e( 'Pour les vendeurs connectés (Store Vendor)', 'wcfm-vendor-categories' ); ?></h3>
                <table class="form-table">
                    <tr>
                        <th scope="row"><?php esc_html_e( 'Texte du lien', 'wcfm-vendor-categories' ); ?></th>
                        <td>
                            <input type="text" name="menu_vendor_text" value="<?php echo esc_attr( $vendor_text ); ?>" class="regular-text" placeholder="<?php esc_attr_e( 'Mon tableau de bord', 'wcfm-vendor-categories' ); ?>" />
                            <p class="description"><?php esc_html_e( 'Le texte affiché pour les vendeurs connectés', 'wcfm-vendor-categories' ); ?></p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><?php esc_html_e( 'URL de destination', 'wcfm-vendor-categories' ); ?></th>
                        <td>
                            <input type="url" name="menu_vendor_url" value="<?php echo esc_url( $vendor_url ); ?>" class="regular-text" placeholder="<?php echo esc_url( home_url( '/my-account/' ) ); ?>" />
                            <p class="description"><?php esc_html_e( 'L\'URL vers laquelle rediriger les vendeurs connectés', 'wcfm-vendor-categories' ); ?></p>
                        </td>
                    </tr>
                </table>
            </div>

            <div class="wcfm-vc-section">
                <h3><?php esc_html_e( 'Shortcode à utiliser', 'wcfm-vendor-categories' ); ?></h3>
                <div class="shortcode-example">
                    <code id="shortcode-menu">[wcfm_conditional_menu_link]</code>
                    <button class="button button-small wcfm-copy-btn" data-clipboard-target="#shortcode-menu">
                        <span class="dashicons dashicons-clipboard"></span> <?php esc_html_e( 'Copier', 'wcfm-vendor-categories' ); ?>
                    </button>
                </div>
            </div>

            <p class="submit">
                <button type="submit" name="wcfm_vc_save_settings" class="button button-primary button-large">
                    <span class="dashicons dashicons-yes"></span>
                    <?php esc_html_e( 'Enregistrer les modifications', 'wcfm-vendor-categories' ); ?>
                </button>
            </p>
        </form>
        <?php
    }

    private function render_styles_tab() {
        $defaults = $this->get_default_styles();
        ?>
        <form method="post" class="wcfm-vc-form">
            <?php wp_nonce_field( 'wcfm_vendor_categories_save' ); ?>
            
            <!-- Styles de la grille des catégories -->
            <div class="wcfm-vc-section">
                <h2><span class="dashicons dashicons-grid-view"></span> <?php esc_html_e( 'Styles de la grille des catégories', 'wcfm-vendor-categories' ); ?></h2>
                <table class="form-table">
                    <tr>
                        <th scope="row"><?php esc_html_e( 'Couleur de fond des cards', 'wcfm-vendor-categories' ); ?></th>
                        <td>
                            <input type="text" name="category_bg_color" value="<?php echo esc_attr( get_option( 'wcfm_vc_category_bg_color', $defaults['category_bg_color'] ) ); ?>" class="wcfm-vc-color-picker" />
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><?php esc_html_e( 'Couleur du texte', 'wcfm-vendor-categories' ); ?></th>
                        <td>
                            <input type="text" name="category_text_color" value="<?php echo esc_attr( get_option( 'wcfm_vc_category_text_color', $defaults['category_text_color'] ) ); ?>" class="wcfm-vc-color-picker" />
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><?php esc_html_e( 'Couleur au survol', 'wcfm-vendor-categories' ); ?></th>
                        <td>
                            <input type="text" name="category_hover_color" value="<?php echo esc_attr( get_option( 'wcfm_vc_category_hover_color', $defaults['category_hover_color'] ) ); ?>" class="wcfm-vc-color-picker" />
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><?php esc_html_e( 'Couleur des bordures', 'wcfm-vendor-categories' ); ?></th>
                        <td>
                            <input type="text" name="category_border_color" value="<?php echo esc_attr( get_option( 'wcfm_vc_category_border_color', $defaults['category_border_color'] ) ); ?>" class="wcfm-vc-color-picker" />
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><?php esc_html_e( 'Fond du badge compteur', 'wcfm-vendor-categories' ); ?></th>
                        <td>
                            <input type="text" name="category_badge_bg" value="<?php echo esc_attr( get_option( 'wcfm_vc_category_badge_bg', $defaults['category_badge_bg'] ) ); ?>" class="wcfm-vc-color-picker" />
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><?php esc_html_e( 'Padding des cards', 'wcfm-vendor-categories' ); ?></th>
                        <td>
                            <input type="text" name="category_card_padding" value="<?php echo esc_attr( get_option( 'wcfm_vc_category_card_padding', $defaults['category_card_padding'] ) ); ?>" placeholder="32px 24px" class="regular-text" />
                            <p class="description"><?php esc_html_e( 'Exemple : 32px 24px', 'wcfm-vendor-categories' ); ?></p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><?php esc_html_e( 'Espacement entre les cards', 'wcfm-vendor-categories' ); ?></th>
                        <td>
                            <input type="text" name="category_grid_gap" value="<?php echo esc_attr( get_option( 'wcfm_vc_category_grid_gap', $defaults['category_grid_gap'] ) ); ?>" placeholder="24px" class="regular-text" />
                            <p class="description"><?php esc_html_e( 'Exemple : 24px', 'wcfm-vendor-categories' ); ?></p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><?php esc_html_e( 'Arrondi des bordures', 'wcfm-vendor-categories' ); ?></th>
                        <td>
                            <input type="text" name="category_border_radius" value="<?php echo esc_attr( get_option( 'wcfm_vc_category_border_radius', $defaults['category_border_radius'] ) ); ?>" placeholder="12px" class="regular-text" />
                            <p class="description"><?php esc_html_e( 'Exemple : 12px', 'wcfm-vendor-categories' ); ?></p>
                        </td>
                    </tr>
                </table>
            </div>

            <!-- Styles des boutiques -->
            <div class="wcfm-vc-section">
                <h2><span class="dashicons dashicons-store"></span> <?php esc_html_e( 'Styles des cards boutiques', 'wcfm-vendor-categories' ); ?></h2>
                <table class="form-table">
                    <tr>
                        <th scope="row"><?php esc_html_e( 'Couleur de fond des cards', 'wcfm-vendor-categories' ); ?></th>
                        <td>
                            <input type="text" name="store_card_bg" value="<?php echo esc_attr( get_option( 'wcfm_vc_store_card_bg', $defaults['store_card_bg'] ) ); ?>" class="wcfm-vc-color-picker" />
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><?php esc_html_e( 'Couleur des bordures', 'wcfm-vendor-categories' ); ?></th>
                        <td>
                            <input type="text" name="store_card_border" value="<?php echo esc_attr( get_option( 'wcfm_vc_store_card_border', $defaults['store_card_border'] ) ); ?>" class="wcfm-vc-color-picker" />
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><?php esc_html_e( 'Couleur de fond du bouton', 'wcfm-vendor-categories' ); ?></th>
                        <td>
                            <input type="text" name="store_button_bg" value="<?php echo esc_attr( get_option( 'wcfm_vc_store_button_bg', $defaults['store_button_bg'] ) ); ?>" class="wcfm-vc-color-picker" />
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><?php esc_html_e( 'Couleur du texte du bouton', 'wcfm-vendor-categories' ); ?></th>
                        <td>
                            <input type="text" name="store_button_text" value="<?php echo esc_attr( get_option( 'wcfm_vc_store_button_text', $defaults['store_button_text'] ) ); ?>" class="wcfm-vc-color-picker" />
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><?php esc_html_e( 'Couleur du titre de la boutique', 'wcfm-vendor-categories' ); ?></th>
                        <td>
                            <input type="text" name="store_title_color" value="<?php echo esc_attr( get_option( 'wcfm_vc_store_title_color', $defaults['store_title_color'] ) ); ?>" class="wcfm-vc-color-picker" />
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><?php esc_html_e( 'Couleur du texte', 'wcfm-vendor-categories' ); ?></th>
                        <td>
                            <input type="text" name="store_text_color" value="<?php echo esc_attr( get_option( 'wcfm_vc_store_text_color', $defaults['store_text_color'] ) ); ?>" class="wcfm-vc-color-picker" />
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><?php esc_html_e( 'Padding des cards', 'wcfm-vendor-categories' ); ?></th>
                        <td>
                            <input type="text" name="store_card_padding" value="<?php echo esc_attr( get_option( 'wcfm_vc_store_card_padding', $defaults['store_card_padding'] ) ); ?>" placeholder="24px" class="regular-text" />
                            <p class="description"><?php esc_html_e( 'Exemple : 24px', 'wcfm-vendor-categories' ); ?></p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><?php esc_html_e( 'Espacement entre les cards', 'wcfm-vendor-categories' ); ?></th>
                        <td>
                            <input type="text" name="store_grid_gap" value="<?php echo esc_attr( get_option( 'wcfm_vc_store_grid_gap', $defaults['store_grid_gap'] ) ); ?>" placeholder="24px" class="regular-text" />
                            <p class="description"><?php esc_html_e( 'Exemple : 24px', 'wcfm-vendor-categories' ); ?></p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><?php esc_html_e( 'Arrondi des bordures', 'wcfm-vendor-categories' ); ?></th>
                        <td>
                            <input type="text" name="store_border_radius" value="<?php echo esc_attr( get_option( 'wcfm_vc_store_border_radius', $defaults['store_border_radius'] ) ); ?>" placeholder="12px" class="regular-text" />
                            <p class="description"><?php esc_html_e( 'Exemple : 12px', 'wcfm-vendor-categories' ); ?></p>
                        </td>
                    </tr>
                </table>
            </div>

            <div class="wcfm-vc-section">
                <button type="button" class="button button-secondary" id="wcfm-vc-reset-styles">
                    <span class="dashicons dashicons-image-rotate"></span>
                    <?php esc_html_e( 'Réinitialiser aux valeurs par défaut', 'wcfm-vendor-categories' ); ?>
                </button>
            </div>

            <p class="submit">
                <button type="submit" name="wcfm_vc_save_settings" class="button button-primary button-large">
                    <span class="dashicons dashicons-yes"></span>
                    <?php esc_html_e( 'Enregistrer les modifications', 'wcfm-vendor-categories' ); ?>
                </button>
            </p>
        </form>
        <?php
    }

    private function get_default_styles() {
        return array(
            // Catégories
            'category_bg_color'       => '#ffffff',
            'category_text_color'     => '#1a1a1a',
            'category_hover_color'    => '#2196f3',
            'category_border_color'   => '#e8eaed',
            'category_badge_bg'       => '#667eea',
            'category_card_padding'   => '32px 24px',
            'category_grid_gap'       => '24px',
            'category_border_radius'  => '12px',
            
            // Boutiques
            'store_card_bg'           => '#ffffff',
            'store_card_border'       => '#e8eaed',
            'store_button_bg'         => '#667eea',
            'store_button_text'       => '#ffffff',
            'store_card_padding'      => '24px',
            'store_grid_gap'          => '24px',
            'store_border_radius'     => '12px',
            'store_title_color'       => '#1a1a1a',
            'store_text_color'        => '#666666',
        );
    }

    private function get_available_custom_fields() {
        $fields           = wcfm_get_option( 'wcfmvm_registration_custom_fields', array() );
        $available_fields = array();

        foreach ( (array) $fields as $field ) {
            if ( empty( $field['label'] ) || empty( $field['enable'] ) ) {
                continue;
            }

            $available_fields[] = array(
                'label' => $field['label'],
                'name'  => sanitize_title( $field['label'] ),
                'type'  => isset( $field['type'] ) ? $field['type'] : 'text',
            );
        }

        return $available_fields;
    }

    private function get_categories_field_name() {
        $configured_name = get_option( 'wcfm_vendor_categories_field_name', '' );
        return ! empty( $configured_name ) ? $configured_name : $this->categories_field_name;
    }

    private function get_category_base() {
        $configured_base = get_option( 'wcfm_vendor_categories_base', '' );
        return ! empty( $configured_base ) ? $configured_base : $this->default_category_base;
    }

    public function activate() {
        $this->register_routes();
        flush_rewrite_rules();
    }

    public function deactivate() {
        flush_rewrite_rules();
    }
}

WCFM_Vendor_Categories_Shortcodes::get_instance();

