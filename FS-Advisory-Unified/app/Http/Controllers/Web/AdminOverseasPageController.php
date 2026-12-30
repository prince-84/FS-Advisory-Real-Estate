<?php

namespace App\Http\Controllers\Web;

class AdminOverseasPageController extends AdminServicePageController
{
    protected string $entityLabel = 'Overseas';
    protected string $entityPlural = 'Overseas';
    protected string $templateName = 'Overseas';
    protected string $idPrefix = 'overseas-';
    protected string $blockPrefix = 'ovs-';
    protected string $routePrefix = 'admin.overseas.pages';
    protected string $urlPrefix = '/overseas';
    protected string $defaultSecondaryText = 'EXPLORE OVERSEAS';
    protected string $defaultSecondaryUrl = '/overseas';
    protected string $defaultHeroSubtitle = 'OVERSEAS INVESTOR ADVISORY';
    protected string $defaultFaqSubtitle = 'OVERSEAS INQUIRIES & DETAILS';
    protected ?string $mainCmsRoute = 'admin.pages.edit';
    protected array $mainCmsRouteParams = ['id' => 'core-overseas'];
}

