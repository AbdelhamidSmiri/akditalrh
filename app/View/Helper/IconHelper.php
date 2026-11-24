<?php

App::uses('AppHelper', 'View/Helper');

/**
 * Lucide icons from the local sprite app/webroot/dist/icons.svg.
 * Add icons in tools/build-icons.mjs, then `npm run build:icons`.
 */
class IconHelper extends AppHelper
{
	protected $_sprite = null;

	/**
	 * @param string $name  Lucide icon name (must be in the sprite)
	 * @param string $class Extra classes (ui-ico--sm, ui-ico--lg, chev...)
	 * @param string|null $label Accessible label; null = decorative
	 * @return string
	 */
	public function svg($name, $class = '', $label = null)
	{
		$aria = $label === null
			? ' aria-hidden="true" focusable="false"'
			: ' role="img" aria-label="' . h($label) . '"';
		return '<svg class="ui-ico' . ($class !== '' ? ' ' . h($class) : '') . '"' . $aria . '>'
			. '<use href="' . $this->spriteUrl() . '#' . h($name) . '"></use></svg>';
	}

	/**
	 * Versioned sprite URL (cache-busted on rebuild).
	 * @return string
	 */
	public function spriteUrl()
	{
		if ($this->_sprite === null) {
			$file = WWW_ROOT . 'dist' . DS . 'icons.svg';
			$v = is_file($file) ? filemtime($file) : '1';
			$this->_sprite = h($this->request->webroot . 'dist/icons.svg?v=' . $v);
		}
		return $this->_sprite;
	}
}
