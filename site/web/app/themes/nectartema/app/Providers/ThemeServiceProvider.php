<?php

namespace App\Providers;

use Roots\Acorn\Sage\SageServiceProvider;

class ThemeServiceProvider extends SageServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        parent::register();
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        parent::boot();

        $this->app['view']->composer(
            'partials.header', // Match the view(s) you specified
            \App\View\Composers\NavigationComposer::class
        );

        $this->enableWooCommerceBlockEditor();
    }

    /**
     * Enable the block editor and REST API taxonomy support for WooCommerce products.
     */
    protected function enableWooCommerceBlockEditor(): void
    {
        add_filter('use_block_editor_for_post_type', function (bool $canEdit, string $postType): bool {
            return $postType === 'product' ? true : $canEdit;
        }, 10, 2);

        foreach (['product_cat', 'product_tag'] as $taxonomy) {
            add_filter("woocommerce_taxonomy_args_{$taxonomy}", function (array $args): array {
                $args['show_in_rest'] = true;

                return $args;
            });
        }
    }
}