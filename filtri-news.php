<?php



namespace Elementor;



class FiltriNews extends Widget_Base

{

    public function get_name()
    {

        return 'filtri-news';

    }



    public function get_title()
    {

        return 'Filtri News';

    }


    public function get_icon()
    {

        return 'eicon-document-file';

    }


    public function get_categories()
    {

        return ['custom'];

    }


    protected function _register_controls()
    {

        $this->start_controls_section(

            'section_title',

            [

                'label' => __('Content', 'elementor'),

                'tab' => Controls_Manager::TAB_CONTENT,

            ]

        );

        $this->end_controls_section();

    }

    protected function render()
    {

        $settings = $this->get_settings_for_display();

        $currentAnno = isset($_GET['anno']) ? $_GET['anno'] : __('anno', 'tlco_theme');

        $currentCategoria = isset($_GET['categoria']) ? $_GET['categoria'] : __('categoria', 'tlco_theme');

        $ids_to_exclude = array();

        $get_terms_to_exclude =  get_terms(

            array(

                'fields'  => 'ids',

                'slug'    => array(

                    'case-history',

                    'per-i-collaboratori',

                    'per-i-giovani',

                    'per-il-sociale',

                    'per-il-territorio',

                    'per-aggregazione',

                    'per-lo-sport'

                ),

                'taxonomy' => 'category',

            )

        );

        if (!is_wp_error($get_terms_to_exclude) && count($get_terms_to_exclude) > 0) {

            $ids_to_exclude = $get_terms_to_exclude;

        }

        $current_lang = apply_filters( 'wpml_current_language', NULL );
        $categories = get_terms(array(

            'taxonomy' => 'category',

            'hide_empty' => true,

            'exclude'    => $ids_to_exclude,
           
            'lang'       => $current_lang ,

        ));

        global $wpdb;

        $yearsList = array();

        $years = $wpdb->get_results(

            $wpdb->prepare(

                "SELECT YEAR(p.post_date) FROM {$wpdb->posts} p INNER JOIN {$wpdb->term_relationships} t ON t.object_id = p.id WHERE p.post_status = 'publish' && t.term_taxonomy_id NOT IN (39, 38, 33, 36, 37, 35, 34) GROUP BY YEAR(p.post_date) DESC"

            ),

            ARRAY_N

        );

        if (is_array($years) && count($years) > 0) {

            foreach ($years as $year) {

                $yearsList[] = $year[0];

            }

        }

?>

    <div class="d-flex flex-row justify-content-end align-items-center">

        <p class="filtri-news-title m-0"><?= __('FILTRA:', 'tlco_theme') ?></p>

        <div class="dropdown mx-3">

            <button class="btn btn-secondary dropdown-toggle" type="button" id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false">

                <p class="text-lowercase m-0"><?php echo $currentCategoria ?></p>

            </button>

            <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">

                <?php

                foreach ($categories as $category) { ?>

                    <li>

                        <a href="<?php echo home_url('/archivio-news/') . '?categoria=' . $category->slug ?>" class="dropdown-item categoria-news" data-categoria="<?php echo $category->name ?>">

                            <?php echo $category->name ?></a>

                    </li>

                <?php } ?>

            </ul>

        </div>

        <div class="dropdown">

            <button class="btn btn-secondary dropdown-toggle" type="button" id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false">

                <p class="text-lowercase m-0"><?php echo $currentAnno ?></p>

            </button>

            <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">

                <?php

                foreach ($yearsList as $item) { ?>

                    <li>

                        <a href="/archivio-news/?anno=<?php echo $item ?>" class="dropdown-item anno-news" data-anno="<?php echo $item ?>">
                        <?php echo $item ?></a>

                    </li>

                <?php } ?>

            </ul>

        </div>



    </div>

<?php

    }



    protected function _content_template()

    {

    }

}

