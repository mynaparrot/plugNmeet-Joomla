<?php
/**
 * @since       3.2.2
 * @package     com_plugnmeet
 * @author      Jibon L. Costa <jibon@mynaparrot.com>
 * @copyright   Copyright (C) MynaParrot SL. All Rights Reserved
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

namespace Mynaparrot\Component\Plugnmeet\Administrator\Field;

// No direct access.
defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Form\FormField;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Uri\Uri;
use Mynaparrot\Component\Plugnmeet\Administrator\Helper\PlugnmeetHelper;

/**
 * Knowledge sources of an AI agent room: media manager selections plus manually entered
 * URLs, kept in one newline separated list of absolute https URLs.
 */
class KnowledgeSourcesField extends FormField
{
	protected $type = 'KnowledgeSources';

	protected function getInput(): string
	{
		$doc = Factory::getApplication()->getDocument();
		$doc->getWebAssetManager()
			->useStyle('com_plugnmeet.admin')
			->useScript('com_plugnmeet.admin');

		$doc->addScriptOptions('plugnmeet.knowledge', array(
			'max'            => PlugnmeetHelper::KNOWLEDGE_SOURCE_MAX_ENTRIES,
			'extensions'     => PlugnmeetHelper::KNOWLEDGE_SOURCE_EXTENSIONS,
			'textExtensions' => PlugnmeetHelper::KNOWLEDGE_SOURCE_TEXT_EXTENSIONS,
			'maxBytes'       => PlugnmeetHelper::KNOWLEDGE_SOURCE_MAX_BYTES,
			'maxTextBytes'   => PlugnmeetHelper::KNOWLEDGE_SOURCE_MAX_TEXT_BYTES,
			'mediaApi'       => Uri::base(true) . '/index.php?option=com_media&format=json',
			'messages'       => array(
				'limit'     => Text::_('COM_PLUGNMEET_KNOWLEDGE_SOURCES_LIMIT'),
				'extension' => Text::_('COM_PLUGNMEET_KNOWLEDGE_SOURCES_EXTENSION'),
				'size'      => Text::_('COM_PLUGNMEET_KNOWLEDGE_SOURCES_SIZE'),
				'invalid'   => Text::_('COM_PLUGNMEET_KNOWLEDGE_SOURCES_INVALID_URL'),
			),
		));

		$modalId  = $this->id . '-media';
		$mediaUrl = Route::_('index.php?option=com_media&view=media&tmpl=component&path=', false);
		$values   = $this->getValues();

		$html   = array();
		$html[] = '<div class="pnm-knowledge-sources" data-media-modal="' . $modalId . '">';
		$html[] = '<p class="form-text pnm-knowledge-intro">' . Text::_('COM_PLUGNMEET_AI_AGENT_ALLOWED_KNOWLEDGE_URLS_DES') . '</p>';
		$html[] = '<p class="form-text pnm-knowledge-hint">' . Text::_('COM_PLUGNMEET_KNOWLEDGE_SOURCES_FORMATS') . '</p>';
		$html[] = '<p class="form-text pnm-knowledge-hint">' . Text::_('COM_PLUGNMEET_KNOWLEDGE_SOURCES_READING') . '</p>';
		$html[] = '<input type="hidden" name="' . $this->name . '" id="' . $this->id . '" class="pnm-knowledge-value"'
			. ' value="' . htmlspecialchars(implode("\n", $values), ENT_QUOTES, 'UTF-8') . '">';
		$html[] = '<ul class="list-group pnm-knowledge-list"></ul>';
		$html[] = '<p class="form-text pnm-knowledge-empty">' . Text::_('COM_PLUGNMEET_KNOWLEDGE_SOURCES_EMPTY') . '</p>';
		$html[] = '<div class="pnm-knowledge-actions">';
		$html[] = '<button type="button" class="btn btn-outline-primary pnm-knowledge-select">'
			. '<span class="icon-folder-open" aria-hidden="true"></span> '
			. Text::_('COM_PLUGNMEET_KNOWLEDGE_SOURCES_SELECT_FILES') . '</button>';
		$html[] = '<div class="input-group">';
		$html[] = '<input type="url" class="form-control pnm-knowledge-url" placeholder="https://example.com/page"'
			. ' aria-label="' . Text::_('COM_PLUGNMEET_KNOWLEDGE_SOURCES_ADD_URL') . '">';
		$html[] = '<button type="button" class="btn btn-outline-secondary pnm-knowledge-add">'
			. Text::_('COM_PLUGNMEET_KNOWLEDGE_SOURCES_ADD_URL') . '</button>';
		$html[] = '</div></div></div>';

		$html[] = HTMLHelper::_(
			'bootstrap.renderModal',
			$modalId,
			array(
				'title'      => Text::_('COM_PLUGNMEET_KNOWLEDGE_SOURCES_SELECT_FILES'),
				'modalWidth' => 90,
				'bodyHeight' => 75,
				'backdrop'   => 'static',
				'footer'     => '<button type="button" class="btn btn-success" data-bs-dismiss="modal">'
					. Text::_('JSELECT') . '</button>',
			),
			'<iframe class="pnm-knowledge-frame" data-src="' . htmlspecialchars($mediaUrl, ENT_QUOTES, 'UTF-8')
			. '" title="' . Text::_('COM_PLUGNMEET_KNOWLEDGE_SOURCES_SELECT_FILES') . '"></iframe>'
		);

		return implode("\n", $html);
	}

	/**
	 * The stored value is a newline separated string, the session of a failed save may hold an array.
	 */
	private function getValues(): array
	{
		$values = is_array($this->value) ? $this->value : preg_split('/[\r\n]+/', (string) $this->value);

		return array_values(array_filter(array_map('trim', $values), static fn($value) => $value !== ''));
	}
}
