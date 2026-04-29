<?php
namespace App\Components\Layout;

use App\Components\Blocks\Footer;
use App\Components\Blocks\Header;
use Runtime\Cabinet\Components\Blocks\CabinetMenu;
use Runtime\Cabinet\Models\Menu;


class DefaultLayout extends \Runtime\DefaultLayout
{
	function render()
	{
		$componentHash = \Runtime\rs::getComponentHash(static::getClassName());
		$__v = new \Runtime\VirtualDom($this);
		$__v->is_render = true;
		
		/* Element div */
		$__v0 = $__v->element("div", (new \Runtime\Map(["class" => \Runtime\rs::className(new \Runtime\Vector("cabinet_layout", $componentHash))])));
		
		/* Element Runtime.Cabinet.Components.Blocks.CabinetMenu */
		$__v0->element("Runtime.Cabinet.Components.Blocks.CabinetMenu", (new \Runtime\Map(["menu" => $this->cabinet_menu, "profile" => $this->cabinet_profile])));
		$__v0->push($this->renderCurrentPage());
		
		return $__v;
	}
	/**
	 * Returns task menu
	 */
	function cabinet_menu(){ return $this->layout->get("cabinet_menu"); }
	/**
	 * Returns profile menu
	 */
	function cabinet_profile(){ return $this->layout->get("cabinet_profile"); }
	
	/* ========= Class init functions ========= */
	function _init()
	{
		parent::_init();
	}
	static function getComponentStyle(){ return ".cabinet_layout.h-84b{--font-size: 14px;--font-input-size: 14px}"; }
	static function getRequiredComponents(){ return new \Runtime\Vector("App.Components.Blocks.Footer", "App.Components.Blocks.Header", "Runtime.Cabinet.Components.Blocks.CabinetMenu"); }
	static function getClassName(){ return "App.Components.Layout.DefaultLayout"; }
}