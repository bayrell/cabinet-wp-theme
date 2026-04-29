"use strict;"
if (typeof App == 'undefined') App = {};
if (typeof App.Components == 'undefined') App.Components = {};
if (typeof App.Components.Layout == 'undefined') App.Components.Layout = {};
App.Components.Layout.DefaultLayout = {
	name: "App.Components.Layout.DefaultLayout",
	extends: Runtime.DefaultLayout,
	methods:
	{
		render: function()
		{
			const rs = use("Runtime.rs");
			const componentHash = rs.getComponentHash(this.getClassName());
			let __v = new Runtime.VirtualDom(this);
			
			/* Element div */
			let __v0 = __v.element("div", new Runtime.Map({"class": rs.className(["cabinet_layout", componentHash])}));
			
			/* Element Runtime.Cabinet.Components.Blocks.CabinetMenu */
			__v0.element("Runtime.Cabinet.Components.Blocks.CabinetMenu", new Runtime.Map({"menu": this.cabinet_menu, "profile": this.cabinet_profile}));
			__v0.push(this.renderCurrentPage());
			
			return __v;
		},
		getClassName: function(){ return "App.Components.Layout.DefaultLayout"; },
	},
	computed:
	{
		/**
		 * Returns task menu
		 */
		cabinet_menu: function(){ return this.layout.get("cabinet_menu"); },
		/**
		 * Returns profile menu
		 */
		cabinet_profile: function(){ return this.layout.get("cabinet_profile"); },
	},
	getComponentStyle: function(){ return ".cabinet_layout.h-84b{--font-size: 14px;--font-input-size: 14px}"; },
	getRequiredComponents: function(){ return new Runtime.Vector("App.Components.Blocks.Footer", "App.Components.Blocks.Header", "Runtime.Cabinet.Components.Blocks.CabinetMenu"); },
};
window["App.Components.Layout.DefaultLayout"] = App.Components.Layout.DefaultLayout;