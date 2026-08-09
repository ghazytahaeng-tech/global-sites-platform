<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Global_Sites_REST_API {

    /**
     * Register REST API hooks.
     */
    public function __construct() {

        add_action(
            'rest_api_init',
            [ $this, 'register_routes' ]
        );
    }

    /**
     * Register REST API routes.
     */
    public function register_routes() {

        register_rest_route(
            'global-sites/v1',
            '/sites',
            [
                'methods'             => WP_REST_Server::READABLE,
                'callback'            => [ $this, 'get_sites' ],
                'permission_callback' => [ $this, 'check_permission' ],
            ]
        );

        register_rest_route(
            'global-sites/v1',
            '/sites/(?P<id>\d+)',
            [
                'methods'             => WP_REST_Server::EDITABLE,
                'callback'            => [ $this, 'update_site' ],
                'permission_callback' => [ $this, 'check_permission' ],

                'args' => [
                    'id' => [
                        'required' => true,
                        'validate_callback' => function ( $value ) {
                            return is_numeric( $value );
                        },
                    ],

                    'country' => [
                        'required' => false,
                        'sanitize_callback' => 'sanitize_text_field',
                    ],

                    'language' => [
                        'required' => false,
                        'sanitize_callback' => 'sanitize_text_field',
                    ],

                    'currency' => [
                        'required' => false,
                        'sanitize_callback' => 'sanitize_text_field',
                    ],
                ],
            ]
        );
    }

    /**
     * Check network administrator permission.
     */
    public function check_permission() {

        return current_user_can(
            'manage_network_options'
        );
    }

    /**
     * Return all sites in the network.
     */
    public function get_sites() {

        $sites = get_sites(
            [
                'number' => 100,
            ]
        );

        $data = [];

        foreach ( $sites as $site ) {

            $blog_id = (int) $site->blog_id;

            $data[] = [
                'id'       => $blog_id,

                'name'     => get_blog_option(
                    $blog_id,
                    'blogname'
                ),

                'url'      => get_site_url(
                    $blog_id
                ),

                'country'  => get_blog_option(
                    $blog_id,
                    'global_sites_country',
                    ''
                ),

                'language' => get_blog_option(
                    $blog_id,
                    'global_sites_language',
                    ''
                ),

                'currency' => get_blog_option(
                    $blog_id,
                    'global_sites_currency',
                    ''
                ),
            ];
        }

        return rest_ensure_response(
            $data
        );
    }

    /**
     * Update site metadata.
     */
    public function update_site(
        WP_REST_Request $request
    ) {

        $site_id = (int) $request['id'];

        /*
         * Verify that the site exists.
         */
        if ( ! get_blog_details( $site_id ) ) {

            return new WP_Error(
                'site_not_found',
                'Site not found.',
                [
                    'status' => 404,
                ]
            );
        }

        /*
         * Get request values.
         */
        $country = $request->get_param(
            'country'
        );

        $language = $request->get_param(
            'language'
        );

        $currency = $request->get_param(
            'currency'
        );

        /*
         * Validate country.
         */
        if (
            ! empty( $country ) &&
            strlen( $country ) > 100
        ) {

            return new WP_Error(
                'invalid_country',
                'Country must be 100 characters or less.',
                [
                    'status' => 400,
                ]
            );
        }

        /*
         * Validate language.
         *
         * Examples:
         * en-US
         * en-GB
         * ar
         * es
         */
        if (
            ! empty( $language ) &&
            ! preg_match(
                '/^[a-zA-Z]{2,3}(-[a-zA-Z]{2,4})?$/',
                $language
            )
        ) {

            return new WP_Error(
                'invalid_language',
                'Language must use a valid language code such as en-US or en.',
                [
                    'status' => 400,
                ]
            );
        }

        /*
         * Validate currency.
         *
         * Examples:
         * USD
         * GBP
         * EUR
         */
        if (
            ! empty( $currency ) &&
            ! preg_match(
                '/^[A-Z]{3}$/',
                strtoupper( $currency )
            )
        ) {

            return new WP_Error(
                'invalid_currency',
                'Currency must be a valid 3-letter uppercase code such as USD or EUR.',
                [
                    'status' => 400,
                ]
            );
        }

        /*
         * Normalize values.
         */
        $country  = sanitize_text_field( $country );
        $language = sanitize_text_field( $language );
        $currency = strtoupper(
            sanitize_text_field( $currency )
        );

        /*
         * Save site options.
         */
        update_blog_option(
            $site_id,
            'global_sites_country',
            $country
        );

        update_blog_option(
            $site_id,
            'global_sites_language',
            $language
        );

        update_blog_option(
            $site_id,
            'global_sites_currency',
            $currency
        );

        /*
         * Return updated site.
         */
        return rest_ensure_response(
            [
                'success' => true,

                'site' => [
                    'id' => $site_id,

                    'name' => get_blog_option(
                        $site_id,
                        'blogname'
                    ),

                    'url' => get_site_url(
                        $site_id
                    ),

                    'country' => get_blog_option(
                        $site_id,
                        'global_sites_country',
                        ''
                    ),

                    'language' => get_blog_option(
                        $site_id,
                        'global_sites_language',
                        ''
                    ),

                    'currency' => get_blog_option(
                        $site_id,
                        'global_sites_currency',
                        ''
                    ),
                ],
            ]
        );
    }
}