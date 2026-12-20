<?php

declare(strict_types=1);

namespace JustCarmen\Webtrees\Module\SimpleFooter;

use Fisharebest\Webtrees\Auth;
use Fisharebest\Webtrees\Http\Exceptions\HttpBadRequestException;
use Fisharebest\Webtrees\Http\Exceptions\HttpNotFoundException;
use Fisharebest\Webtrees\Http\RequestHandlers\TreePage;
use Fisharebest\Webtrees\I18N;
use Fisharebest\Webtrees\Tree;
use Fisharebest\Webtrees\View;
use Fisharebest\Webtrees\Registry;
use Fisharebest\Webtrees\FlashMessages;
use Fisharebest\Webtrees\Services\TreeService;
use Psr\Http\Message\ResponseInterface;
use Fisharebest\Localization\Translation;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;
use Fisharebest\Webtrees\Module\AbstractModule;
use Fisharebest\Webtrees\Module\ModuleConfigTrait;
use JustCarmen\Webtrees\Traits\ModuleCustomTrait;
use Fisharebest\Webtrees\Module\ModuleFooterTrait;
use Fisharebest\Webtrees\Module\ModuleConfigInterface;
use Fisharebest\Webtrees\Module\ModuleCustomInterface;
use Fisharebest\Webtrees\Module\ModuleFooterInterface;
use Fisharebest\Webtrees\Http\RequestHandlers\ModulesFootersAction;
use JustCarmen\Webtrees\Internationalization\MoreI18N;

use function array_column;
use function array_key_exists;
use function array_filter;
use function array_values;
use function file_exists;
use function htmlentities;
use function in_array;
use function is_array;
use function json_decode;
use function json_encode;
use function preg_match;
use function preg_replace;
use function redirect;
use function route;
use function strtolower;
use function trim;

/**
 * Anonymous class - provide a custom footer (link) and page
 */
return new class extends AbstractModule implements ModuleCustomInterface, ModuleFooterInterface, ModuleConfigInterface, RequestHandlerInterface
{
    use ModuleCustomTrait;
    use ModuleFooterTrait;
    use ModuleConfigTrait;

    protected const ROUTE_URL   = '/tree/{tree}/jc-simple-footer/{footer}';

    /**
     * @var string
     */
    public const CUSTOM_VERSION = '1.2';

    /**
     * @var string
     */
    public const CUSTOM_AUTHOR = 'JustCarmen';

    /**
     * @var string
     */
    private const GITHUB_REPO = self::CUSTOM_AUTHOR . '/webtrees-simple-footer';

    /**
     * @var string
     */
    public const CUSTOM_SUPPORT_URL = 'https://github.com/' . self::GITHUB_REPO . '/issues';

    /**
     * @var string
     */
    public const CUSTOM_LATEST_VERSION = 'https://api.github.com/repos/' . self::GITHUB_REPO . '/releases/latest';

    /**
     * How should this module be identified in the control panel, etc.?
     *
     * @return string
     */
    public function title(): string
    {
        /* I18N: Name of a module */
        return I18N::translate('Simple Footer Module');
    }

    /**
     * A sentence describing what this module does.
     *
     * @return string
     */
    public function description(): string
    {
        /* I18N: Description of the “Simple Footer” module */
        return I18N::translate('Add an extra footer and page.');
    }

    /**
     * {@inheritDoc}
     * @see \Fisharebest\Webtrees\Module\ModuleCustomInterface::customModuleAuthorName()
     */
    public function customModuleAuthorName(): string
    {
        return self::CUSTOM_AUTHOR;
    }

    /**
     * {@inheritDoc}
     * @see \Fisharebest\Webtrees\Module\ModuleCustomInterface::customModuleVersion()
     */
    public function customModuleVersion(): string
    {
        return self::CUSTOM_VERSION;
    }

    /**
     * A URL that will provide the latest stable version of this module.
     *
     * @return string
     */
    public function customModuleLatestVersionUrl(): string
    {
        return 'https://raw.githubusercontent.com/' . self::CUSTOM_AUTHOR . '/' . self::GITHUB_REPO . '/main/latest-version.txt';
    }

    /**
     * {@inheritDoc}
     * @see \Fisharebest\Webtrees\Module\ModuleCustomInterface::customModuleSupportUrl()
     */
    public function customModuleSupportUrl(): string
    {
        return self::CUSTOM_SUPPORT_URL;
    }


    /**
     * Bootstrap the module
     */
    public function boot(): void
    {
        Registry::routeFactory()->routeMap()
            ->get(static::class, static::ROUTE_URL, $this);

        // Register a namespace for our views.
        View::registerNamespace($this->name(), $this->resourcesFolder() . 'views/');
    }

    /**
     * Where does this module store its resources
     *
     * @return string
     */
    public function resourcesFolder(): string
    {
        return __DIR__ . '/resources/';
    }

    /**
     * @param ServerRequestInterface $request
     *
     * @return ResponseInterface
     */
    public function getAdminAction(ServerRequestInterface $request): ResponseInterface
    {
        $this->layout = 'layouts/administration';

        return $this->viewResponse($this->name() . '::edit', [
            'title'         => $this->title(),
            'footer_items'  => $this->getFooterItems(),
            'tree_ids'      => $this->getTreeOptions(),
        ]);
    }

    /**
     * Save the user preference.
     *
     * @param ServerRequestInterface $request
     *
     * @return ResponseInterface
     */
    public function postAdminAction(ServerRequestInterface $request): ResponseInterface
    {
        $params = (array) $request->getParsedBody();
        $footer_text = (array) ($params['footer-text'] ?? []);
        $page_title        = (array) ($params['page-title'] ?? []);
        $page_body         = (array) ($params['page-body'] ?? []);
        $translation_group = (array) ($params['translation-group'] ?? []);
        $languages         = (array) ($params['languages'] ?? []);
        $gedcom_ids        = (array) ($params['gedcom_id'] ?? []);
        $tree_options      = $this->getTreeOptions();
        $items             = [];

        foreach ($footer_text as $index => $text) {
            $text = trim((string) $text);

            if ($text === '') {
                continue;
            }

            $base_id = $this->getSlug($text);
            $id      = $base_id;
            $suffix  = 2;

            while (in_array($id, array_column($items, 'id'), true)) {
                $id = $base_id . '-' . $suffix;
                $suffix++;
            }

            $item_languages = (array) ($languages[$index] ?? []);
            $gedcom_id      = trim((string) ($gedcom_ids[$index] ?? ''));

            if (
                $gedcom_id !== '' &&
                (preg_match('/^[1-9][0-9]*$/', $gedcom_id) !== 1 || !array_key_exists((int) $gedcom_id, $tree_options))
            ) {
                throw new HttpBadRequestException(I18N::translate('The selected family tree is invalid.'));
            }

            $items[] = [
                'id'                => $id,
                'footer_text'       => $text,
                'page_title'        => trim((string) ($page_title[$index] ?? '')),
                'page_body'         => (string) ($page_body[$index] ?? ''),
                'translation_group' => trim((string) ($translation_group[$index] ?? '')),
                'languages'         => array_values(array_filter(
                    $item_languages,
                    static fn ($language): bool => is_string($language) && $language !== ''
                )),
                'gedcom_id'         => $gedcom_id === '' ? null : (int) $gedcom_id,
            ];
        }

        $this->setPreference('footer-items', json_encode($items, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR));

        $message = MoreI18N::xlate('The preferences for the module “%s” have been updated.', $this->title());
        FlashMessages::addMessage($message, 'success');

        return redirect(route(ModulesFootersAction::class));
    }

    /**
     * A footer, to be added at the bottom of every page.
     *
     * @param ServerRequestInterface $request
     *
     * @return string
     */
    public function getFooter(ServerRequestInterface $request): string
    {
        $tree = $request->getAttribute('tree');
        $footer = '';

        foreach ($this->getFooterItems() as $index => $item) {
            if (!$this->isItemVisible($item, $tree instanceof Tree ? $tree : null, I18N::languageTag())) {
                continue;
            }

            $url = route(self::class, [
                'tree'   => $tree ? $tree->name() : null,
                'footer' => $item['id']
            ]);

            $footer .= view($this->name() . '::footer', [
                'link'          => $item['page_title'] !== '' && $item['page_body'] !== '',
                'url'           => $url,
                'footer_text'   => $item['footer_text'],
                'footer_number' => $index + 1,
            ]);
        }

        return $footer;
    }

    /**
     * @param ServerRequestInterface $request
     *
     * @return ResponseInterface
     */
    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        $tree = $request->getAttribute('tree');
        assert($tree instanceof Tree);

        $footer = $request->getAttribute('footer');
        $items          = $this->getFooterItems();
        $requested_item = null;
        $language = I18N::languageTag();

        foreach ($items as $candidate) {
            if ($candidate['id'] === $footer) {
                $requested_item = $candidate;
                break;
            }
        }

        if ($requested_item === null) {
            throw new HttpNotFoundException();
        }

        $item = $requested_item;

        if (!$this->isItemVisible($item, $tree, $language)) {
            $item = null;
            $translation_group = $requested_item['translation_group'];

            if ($translation_group !== '') {
                foreach ($items as $candidate) {
                    if (
                        $candidate['translation_group'] === $translation_group &&
                        $this->isItemVisible($candidate, $tree, $language)
                    ) {
                        $item = $candidate;
                        break;
                    }
                }
            }

            if ($item === null) {
                return redirect(route(TreePage::class, ['tree' => $tree->name()]));
            }

            return redirect(route(self::class, [
                'tree'   => $tree->name(),
                'footer' => $item['id'],
            ]));
        }

        $page_title = $item['page_title'];
        $page_body  = $item['page_body'];

        return $this->viewResponse($this->name() . '::page', [
            'tree'          => $tree,
            'title'         => $this->title(),
            'module'        => $this->name(),
            'is_admin'      => Auth::isAdmin(),
            'page_title'    => $page_title,
            'page_body'     => $page_body
        ]);
    }

    /**
     * Get the url slug for this page
     */
    public function getSlug(string $string): string
    {
        return preg_replace('/\s+/', '-', strtolower(preg_replace("/&([a-z])[a-z]+;/i", "$1", htmlentities($string))));
    }

    /**
     * Load multiple footer items, with a fallback for existing installations.
     *
     * @return array<int,array{id:string,footer_text:string,page_title:string,page_body:string,translation_group:string,languages:array<int,string>,gedcom_id:int|null}>
     */
    private function getFooterItems(): array
    {
        $stored = $this->getPreference('footer-items');

        if ($stored !== '') {
            try {
                $items = json_decode($stored, true, 512, JSON_THROW_ON_ERROR);
            } catch (\JsonException) {
                $items = null;
            }

            if (is_array($items)) {
                $valid = [];

                foreach ($items as $item) {
                    if (!is_array($item)) {
                        continue;
                    }

                    $footer_text = trim((string) ($item['footer_text'] ?? ''));

                    if ($footer_text === '') {
                        continue;
                    }

                    $id = trim((string) ($item['id'] ?? ''));
                    $languages = $item['languages'] ?? [];
                    $languages = is_array($languages) ? $languages : [];
                    $gedcom_id = (int) ($item['gedcom_id'] ?? 0);

                    $valid[] = [
                        'id'                => preg_match('/^[a-zA-Z0-9_-]+$/', $id) === 1
                            ? $id
                            : $this->getSlug($footer_text),
                        'footer_text'       => $footer_text,
                        'page_title'        => trim((string) ($item['page_title'] ?? '')),
                        'page_body'         => (string) ($item['page_body'] ?? ''),
                        'translation_group' => trim((string) ($item['translation_group'] ?? '')),
                        'languages'         => array_values(array_filter(
                            $languages,
                            static fn ($language): bool => is_string($language) && $language !== ''
                        )),
                        'gedcom_id'         => $gedcom_id > 0 ? $gedcom_id : null,
                    ];
                }

                return $valid;
            }
        }

        $footer_text = trim((string) $this->getPreference('footer-text'));

        if ($footer_text === '') {
            return [];
        }

        return [[
            'id'                => $this->getSlug($footer_text),
            'footer_text'       => $footer_text,
            'page_title'        => trim((string) $this->getPreference('page-title')),
            'page_body'         => (string) $this->getPreference('page-body'),
            'translation_group' => '',
            'languages'         => [],
            'gedcom_id'         => null,
        ]];
    }

    /**
     * @return array<int|string,string>
     */
    private function getTreeOptions(): array
    {
        $trees = Registry::container()->get(TreeService::class)->all()
            ->mapWithKeys(static fn (Tree $tree): array => [$tree->id() => $tree->title()])
            ->all();

        return ['' => I18N::translate('All')] + $trees;
    }

    /**
     * @param array{id:string,footer_text:string,page_title:string,page_body:string,translation_group:string,languages:array<int,string>,gedcom_id:int|null} $item
     */
    private function isItemVisible(array $item, ?Tree $tree, string $language): bool
    {
        return ($item['gedcom_id'] === null || ($tree !== null && $item['gedcom_id'] === $tree->id()))
            && ($item['languages'] === [] || in_array($language, $item['languages'], true));
    }

    /**
     * Additional/updated translations.
     *
     * @param string $language
     *
     * @return array<string>
     */
    public function customTranslations(string $language): array
    {
        $file = $this->resourcesFolder() . 'lang/' . $language . '.php';

        return file_exists($file) ? (new Translation($file))->asArray() : [];
    }
};
