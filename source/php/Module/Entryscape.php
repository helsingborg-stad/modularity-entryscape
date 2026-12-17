<?php
declare(strict_types=1);

namespace ModularityEntryscape\Module;

/**
 * Class Entryscape
 * @package ModularityContact\Module
 */
class Entryscape extends \Modularity\Module
{
    public $slug = 'entryscape';
    public $supports = [];

    public function init()
    {
        $this->nameSingular = __('Entryscape Facet', 'modularity-entryscape');
        $this->namePlural = __('Entryscape Facets', 'modularity-entryscape');
        $this->description = __('Entryscape view for facetting.', 'modularity-entryscape');
    }

    /**
     * Data array
     * @return array $data
     */
    public function data(): array
    {
        $data = [];

        //Append field config
        $data = array_merge($data, (array) \Modularity\Helper\FormatObject::camelCase($this->getFields()));

        //Get slug of clickurl
        $data['entryscapeClickUrl'] = $this->getSlugFromUrl($data['entryscapeClickUrl'] ?? '');

        //Remove slashes
        $data['entryscapeStore'] = $this->trimSlashes($data['entryscapeStore'] ?? '');

        //Translations
        $data['lang'] = (object) [
            'configurationTitle' => __('Entryscape', 'modularity-entryscape'),
            'configurationMessage' => __('Enter the Entryscape store URL to display datasets.', 'modularity-entryscape'),
            'numberOfResults' => __('results returned on your query.', 'modularity-entryscape'),
            'noResults' => __('No dataset is matching your search query.', 'modularity-entryscape'),
            'numberOfItemsInDirectory' => __('items in directory.', 'modularity-entryscape'),
            'displaying' => __('Displaying all', 'modularity-entryscape'),
            'metadataHeader' => __('Dataset details', 'modularity-entryscape'),
            'dataPreview' => __('Data preview', 'modularity-entryscape'),
            'showMore' => __('Show more', 'modularity-entryscape'),
            'showLess' => __('Show less', 'modularity-entryscape'),
            'moreInfo' => __('More information', 'modularity-entryscape'),
            'lessInfo' => __('Less information', 'modularity-entryscape'),
        ];

        $data['hasContent'] = !empty($data['entryscapeStore']);

        if ($data['hasContent']) {
            $data['templates'] = $this->getTemplates($data['lang']);
        }

        return $data;
    }

    private function getTemplates(object $lang): object
    {
        return (object) [
            'datasetView' => modularity_entryscape_render_blade_view('dataset.datasetView', ['lang' => $lang]),
            'facetSearchLayout' => modularity_entryscape_render_blade_view('dataset.datasetFacetSearchLayout'),
            'filteredResults' => modularity_entryscape_render_blade_view('dataset.datasetResults', ['lang' => $lang, 'hasFilter' => true]),
            'results' => modularity_entryscape_render_blade_view('dataset.datasetResults', ['lang' => $lang, 'hasFilter' => false]),
            'notice' => modularity_entryscape_render_blade_view('dataset.notice', ['title' => '', 'message' => $lang->noResults]),
            'rowHead' => modularity_entryscape_render_blade_view('dataset.datasetListRowHead'),
            'listBody' => modularity_entryscape_render_blade_view('dataset.datasetListBody'),
            'preview' => modularity_entryscape_render_blade_view('dataset.datasetPreview'),
        ];
    }

    /**
     * Get slug from url
     *
     * @param string $url
     * @return string
     */
    private function getSlugFromUrl($url): string
    {
        return $this->trimSlashes(parse_url($url, PHP_URL_PATH) ?: '');
    }

    /**
     * Trim slashes
     *
     * @param string $url
     * @return string
     */
    private function trimSlashes($string): string
    {
        return ltrim(rtrim($string, '/'), '/');
    }

    /**
     * Blade Template
     * @return string
     */
    public function template(): string
    {
        return 'view.blade.php';
    }

    /**
     * Style - Register & adding css
     * @return void
     */
    public function style()
    {
        $this->wpEnqueue?->add('css/modularity-entryscape.css', [], '1.0.0');
    }

    /**
     * Available "magic" methods for modules:
     * init()            What to do on initialization
     * data()            Use to send data to view (return array)
     * style()           Enqueue style only when module is used on page
     * script            Enqueue script only when module is used on page
     * adminEnqueue()    Enqueue scripts for the module edit/add page in admin
     * template()        Return the view template (blade) the module should use when displayed
     */
}
