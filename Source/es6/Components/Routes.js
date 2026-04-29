"use strict;"
/*!
 *  Routes
 */
if (typeof App == 'undefined') App = {};
if (typeof App.Components == 'undefined') App.Components = {};
App.Components.Routes = class extends Runtime.Web.BaseRoute
{
	/**
	 * Returns layout name
	 */
	static getLayoutName(){ return "default"; }
	
	
	/**
	 * Returns middleware
	 */
	static getMiddleware()
	{
		return Runtime.Vector.create([
			new Runtime.Cabinet.CabinetMiddleware(),
		]);
	}
	
	
	/**
	 * Returns routes
	 */
	static getRoutes()
	{
		return Runtime.Vector.create([
			new Runtime.Web.RouteAction(Runtime.Map.create({
				"uri": "/",
				"name": "app:root",
				"action": "actionRedirect",
			})),
			new Runtime.Web.RouteAction(Runtime.Map.create({
				"uri": "/{lang}",
				"name": "app:root:lang",
				"action": "actionRedirect",
			})),
			new Runtime.Web.RouteModel(Runtime.Map.create({
				"uri": "/{lang}/",
				"name": "app:index",
				"model": "App.Components.Pages.IndexPage.IndexPageModel",
			})),
			new Runtime.Web.RoutePage(Runtime.Map.create({
				"uri": "/{lang}/thank-you.html",
				"name": "app:thank_you_page",
				"page": "App.Components.Pages.ThankYouPage",
				"data": Runtime.Map.create({
					"title": "Ваше сообщение успешно отправлено",
					"robots": Runtime.Vector.create(["nofollow", "noindex"]),
				}),
			})),
		]);
	}
	
	
	/**
	 * Action redirect
	 */
	static async actionRedirect(container)
	{
		let lang = container.layout.lang;
		if (container.route.name == "app:root") lang = "en";
		container.setResponse(new Runtime.Web.RedirectResponse("/" + String(lang) + String("/")));
	}
	
	
	/* ========= Class init functions ========= */
	_init()
	{
		super._init();
	}
	static getClassName(){ return "App.Components.Routes"; }
	static getMethodsList(){ return null; }
	static getMethodInfoByName(field_name){ return null; }
	static getInterfaces(){ return []; }
};
window["App.Components.Routes"] = App.Components.Routes;