<?php
/*!
 *  Routes
 */
namespace App\Components;

use Runtime\Cabinet\CabinetMiddleware;
use Runtime\Web\BaseRoute;
use Runtime\Web\Middleware;
use Runtime\Web\RedirectResponse;
use Runtime\Web\RenderContainer;
use Runtime\Web\RouteAction;
use Runtime\Web\RouteInfo;
use Runtime\Web\RouteModel;
use Runtime\Web\RoutePage;


class Routes extends \Runtime\Web\BaseRoute
{
	/**
	 * Returns layout name
	 */
	static function getLayoutName(){ return "default"; }
	
	
	/**
	 * Returns middleware
	 */
	static function getMiddleware()
	{
		return new \Runtime\Vector(
			new \Runtime\Cabinet\CabinetMiddleware(),
		);
	}
	
	
	/**
	 * Returns routes
	 */
	static function getRoutes()
	{
		return new \Runtime\Vector(
			new \Runtime\Web\RouteAction(new \Runtime\Map([
				"uri" => "/",
				"name" => "app:root",
				"action" => "actionRedirect",
			])),
			new \Runtime\Web\RouteAction(new \Runtime\Map([
				"uri" => "/{lang}",
				"name" => "app:root:lang",
				"action" => "actionRedirect",
			])),
			new \Runtime\Web\RouteModel(new \Runtime\Map([
				"uri" => "/{lang}/",
				"name" => "app:index",
				"model" => "App.Components.Pages.IndexPage.IndexPageModel",
			])),
			new \Runtime\Web\RoutePage(new \Runtime\Map([
				"uri" => "/{lang}/thank-you.html",
				"name" => "app:thank_you_page",
				"page" => "App.Components.Pages.ThankYouPage",
				"data" => new \Runtime\Map([
					"title" => "Ваше сообщение успешно отправлено",
					"robots" => new \Runtime\Vector("nofollow", "noindex"),
				]),
			])),
		);
	}
	
	
	/**
	 * Action redirect
	 */
	static function actionRedirect($container)
	{
		$lang = $container->layout->lang;
		if ($container->route->name == "app:root") $lang = "en";
		$container->setResponse(new \Runtime\Web\RedirectResponse("/" . $lang . "/"));
	}
	
	
	/* ========= Class init functions ========= */
	function _init()
	{
		parent::_init();
	}
	static function getClassName(){ return "App.Components.Routes"; }
	static function getMethodsList(){ return null; }
	static function getMethodInfoByName($field_name){ return null; }
}