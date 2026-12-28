<?php

namespace App\Http\Controllers\Web;

class AdminToolPageController extends AdminServicePageController
{
    protected string $entityLabel = 'Tool';
    protected string $entityPlural = 'Tools';
    protected string $templateName = 'Tool';
    protected string $idPrefix = 'tool-';
    protected string $blockPrefix = 'tool-';
    protected string $routePrefix = 'admin.tools.pages';
    protected string $urlPrefix = '/tools';
    protected string $defaultSecondaryText = 'EXPLORE TOOLS';
    protected string $defaultSecondaryUrl = '/tools';
    protected string $defaultHeroSubtitle = 'PRECISION ADVISORY TOOL';
    protected string $defaultFaqSubtitle = 'TOOL INQUIRIES & DETAILS';
    protected ?string $mainCmsRoute = 'admin.pages.edit';
    protected array $mainCmsRouteParams = ['id' => 'core-tools'];
}

