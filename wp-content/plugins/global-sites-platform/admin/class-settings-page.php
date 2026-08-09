<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Global_Sites_Settings_Page {

    public function __construct() {

        add_action(
            'network_admin_menu',
            [ $this, 'add_menu_page' ]
        );
    }

    public function add_menu_page() {

        add_menu_page(
            'Global Sites Platform',
            'Global Sites',
            'manage_network_options',
            'global-sites-settings',
            [ $this, 'render_page' ],
            'dashicons-admin-site',
            30
        );
    }

    public function render_page() {

        $this->render_sites_list();
    }

    private function render_sites_list() {

        $rest_nonce = wp_create_nonce( 'wp_rest' );

        ?>

        <div class="wrap">

            <h1>Global Sites Platform</h1>

            <div class="notice notice-info">
                <p>
                    REST API endpoint:
                    <code>/wp-json/global-sites/v1/sites</code>
                </p>
            </div>

            <p>
                Manage websites in the WordPress Multisite network.
            </p>

            <table class="widefat striped">

                <thead>
                    <tr>
                        <th>Site</th>
                        <th>URL</th>
                        <th>Site ID</th>
                        <th>Country</th>
                        <th>Language</th>
                        <th>Currency</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody id="global-sites-table-body">

                    <tr>
                        <td colspan="7">
                            Loading sites...
                        </td>
                    </tr>

                </tbody>

            </table>


            <!-- Edit Panel -->

            <div
                id="global-sites-edit-panel"
                style="display:none; margin-top:20px;"
            >

                <h2>Edit Site</h2>

                <table class="form-table">

                    <tr>
                        <th>
                            <label for="global-sites-country">
                                Country
                            </label>
                        </th>

                        <td>
                            <input
                                type="text"
                                id="global-sites-country"
                                class="regular-text"
                            >
                        </td>
                    </tr>


                    <tr>
                        <th>
                            <label for="global-sites-language">
                                Language
                            </label>
                        </th>

                        <td>
                            <input
                                type="text"
                                id="global-sites-language"
                                class="regular-text"
                            >
                        </td>
                    </tr>


                    <tr>
                        <th>
                            <label for="global-sites-currency">
                                Currency
                            </label>
                        </th>

                        <td>
                            <input
                                type="text"
                                id="global-sites-currency"
                                class="regular-text"
                            >
                        </td>
                    </tr>

                </table>


                <button
                    type="button"
                    class="button button-primary"
                    id="global-sites-save"
                >
                    Save Settings
                </button>

            </div>

        </div>


        <script>

        document.addEventListener(
            'DOMContentLoaded',
            function () {

                /*
                 * Store all sites.
                 */
                window.globalSites = [];

                /*
                 * Store currently selected site.
                 */
                window.currentSiteId = null;


                /*
                 * Load sites.
                 */
                fetch(
                    '<?php echo esc_url( rest_url( 'global-sites/v1/sites' ) ); ?>',
                    {
                        method: 'GET',

                        headers: {
                            'X-WP-Nonce':
                                '<?php echo esc_js( $rest_nonce ); ?>'
                        }
                    }
                )

                .then(function (response) {

                    if (!response.ok) {

                        throw new Error(
                            'API request failed: ' +
                            response.status
                        );
                    }

                    return response.json();
                })

                .then(function (sites) {

                    /*
                     * Save sites globally.
                     */
                    window.globalSites = sites;

                    console.log(
                        'Global Sites API:',
                        sites
                    );


                    /*
                     * Find table body.
                     */
                    const tableBody =
                        document.getElementById(
                            'global-sites-table-body'
                        );


                    /*
                     * Clear loading message.
                     */
                    tableBody.innerHTML = '';


                    /*
                     * Render every site.
                     */
                    sites.forEach(function (site) {

                        const row =
                            document.createElement('tr');


                        row.innerHTML = `

                            <td>
                                ${site.name || ''}
                            </td>

                            <td>
                                <a
                                    href="${site.url}"
                                    target="_blank"
                                >
                                    ${site.url || ''}
                                </a>
                            </td>

                            <td>
                                ${site.id || ''}
                            </td>

                            <td>
                                ${site.country || ''}
                            </td>

                            <td>
                                ${site.language || ''}
                            </td>

                            <td>
                                ${site.currency || ''}
                            </td>

                            <td>
                                <button
                                    type="button"
                                    class="button global-sites-edit"
                                    data-site-id="${site.id}"
                                >
                                    Edit
                                </button>
                            </td>

                        `;


                        tableBody.appendChild(row);
                    });

                })

                .catch(function (error) {

                    console.error(
                        'Global Sites API Error:',
                        error
                    );


                    document.getElementById(
                        'global-sites-table-body'
                    ).innerHTML = `

                        <tr>

                            <td colspan="7">

                                Failed to load sites.

                            </td>

                        </tr>

                    `;
                });


                /*
                 * Handle Edit button.
                 */
                document.addEventListener(
                    'click',
                    function (event) {

                        if (
                            !event.target.classList.contains(
                                'global-sites-edit'
                            )
                        ) {
                            return;
                        }


                        /*
                         * Get selected site ID.
                         */
                        const siteId =
                            event.target.dataset.siteId;


                        /*
                         * Remember selected site.
                         */
                        window.currentSiteId =
                            siteId;


                        console.log(
                            'Editing site:',
                            siteId
                        );


                        /*
                         * Find site.
                         */
                        const site =
                            window.globalSites.find(
                                function (item) {

                                    return String(item.id) ===
                                        String(siteId);
                                }
                            );


                        if (!site) {

                            console.error(
                                'Site not found:',
                                siteId
                            );

                            return;
                        }


                        /*
                         * Show edit panel.
                         */
                        document.getElementById(
                            'global-sites-edit-panel'
                        ).style.display = 'block';


                        /*
                         * Fill Country.
                         */
                        document.getElementById(
                            'global-sites-country'
                        ).value =
                            site.country || '';


                        /*
                         * Fill Language.
                         */
                        document.getElementById(
                            'global-sites-language'
                        ).value =
                            site.language || '';


                        /*
                         * Fill Currency.
                         */
                        document.getElementById(
                            'global-sites-currency'
                        ).value =
                            site.currency || '';


                        /*
                         * Scroll to edit panel.
                         */
                        document.getElementById(
                            'global-sites-edit-panel'
                        ).scrollIntoView({
                            behavior: 'smooth'
                        });

                    }
                );


                /*
                 * Handle Save button.
                 */
                document.getElementById(
                    'global-sites-save'
                ).addEventListener(
                    'click',
                    function () {


                        /*
                         * Make sure a site was selected.
                         */
                        if (!window.currentSiteId) {

                            alert(
                                'Please select a site first.'
                            );

                            return;
                        }


                        /*
                         * Get selected site ID.
                         */
                        const siteId =
                            window.currentSiteId;


                        /*
                         * Get form values.
                         */
                        const country =
                            document.getElementById(
                                'global-sites-country'
                            ).value;


                        const language =
                            document.getElementById(
                                'global-sites-language'
                            ).value;


                        const currency =
                            document.getElementById(
                                'global-sites-currency'
                            ).value;


                        console.log(
                            'Saving site:',
                            siteId
                        );


                        /*
                         * Send PUT request.
                         */
                        fetch(
                            '<?php echo esc_url( rest_url( 'global-sites/v1/sites/' ) ); ?>' + siteId,
                            {
                                method: 'PUT',

                                headers: {

                                    'Content-Type':
                                        'application/json',

                                    'X-WP-Nonce':
                                        '<?php echo esc_js( $rest_nonce ); ?>'
                                },

                                body: JSON.stringify({

                                    country:
                                        country,

                                    language:
                                        language,

                                    currency:
                                        currency
                                })
                            }
                        )


                        .then(function (response) {

                            if (!response.ok) {

                                throw new Error(
                                    'Save failed: ' +
                                    response.status
                                );
                            }

                            return response.json();
                        })


                        .then(function (data) {

                            console.log(
                                'Site updated:',
                                data
                            );


                            /*
                             * Update local site data.
                             */
                            const updatedSite =
                                data.site;


                            const index =
                                window.globalSites.findIndex(
                                    function (site) {

                                        return String(site.id) ===
                                            String(
                                                updatedSite.id
                                            );
                                    }
                                );


                            if (index !== -1) {

                                window.globalSites[index] =
                                    updatedSite;
                            }


                            /*
                             * Refresh table.
                             */
                            const tableBody =
                                document.getElementById(
                                    'global-sites-table-body'
                                );


                            const row =
                                tableBody.querySelector(
                                    `button[data-site-id="${updatedSite.id}"]`
                                );


                            if (row) {

                                const tableRow =
                                    row.closest('tr');


                                const cells =
                                    tableRow.querySelectorAll(
                                        'td'
                                    );


                                cells[3].textContent =
                                    updatedSite.country || '';


                                cells[4].textContent =
                                    updatedSite.language || '';


                                cells[5].textContent =
                                    updatedSite.currency || '';
                            }


                            alert(
                                'Site settings saved successfully.'
                            );

                        })


                        .catch(function (error) {

                            console.error(
                                'Save error:',
                                error
                            );


                            alert(
                                'Failed to save site settings.'
                            );
                        });

                    }
                );

            }
        );

        </script>

        <?php
    }
}