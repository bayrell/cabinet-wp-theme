<?php
/*
 *  Seo
*/
namespace App\Components\Blocks;


class Seo extends \Runtime\Component
{
	function render()
	{
		$componentHash = \Runtime\rs::getComponentHash(static::getClassName());
		$__v = new \Runtime\VirtualDom($this);
		$__v->is_render = true;
		
		/* Element meta */
		$__v->element("meta", (new \Runtime\Map(["charset" => $this->layout->content_type])));
		
		/* Element meta */
		$__v->element("meta", (new \Runtime\Map(["http-equiv" => "Content-Type", "content" => "text/html; " . $this->layout->content_type])));
		
		/* Element meta */
		$__v->element("meta", (new \Runtime\Map(["http-equiv" => "Content-Language", "content" => $this->layout->getLocale()])));
		
		/* Element meta */
		$__v->element("meta", (new \Runtime\Map(["http-equiv" => "X-UA-Compatible", "content" => "IE=edge"])));
		
		return $__v;
	}
	
	/* ========= Class init functions ========= */
	function _init()
	{
		parent::_init();
	}
	static function getComponentStyle(){ return ""; }
	static function getRequiredComponents(){ return new \Runtime\Vector(); }
	static function getClassName(){ return "App.Components.Blocks.Seo"; }
}