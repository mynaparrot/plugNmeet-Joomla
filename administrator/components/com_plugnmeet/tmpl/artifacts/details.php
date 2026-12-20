<?php
/**
 * @since       2.0.0
 * @package     com_plugnmeet
 * @author      Jibon L. Costa <jibon@mynaparrot.com>
 * @copyright   Copyright (C) MynaParrot SL. All Rights Reserved
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

// No direct access
defined('_JEXEC') or die;

use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;

if (!$this->artifact->status) :
    ?>
    <div class="alert alert-danger">
        <?php echo $this->escape($this->artifact->msg); ?>
    </div>
    <?php
    return;
endif;
?>

<div class="plugnmeet-details-header">
    <h1><?php echo Text::_('COM_PLUGNMEET_ARTIFACT_DETAILS'); ?></h1>
    <div class="plugnmeet-header-actions">
        <a href="<?php echo $this->backUrl; ?>" class="btn btn-secondary">
            <?php echo Text::_('COM_PLUGNMEET_ARTIFACT_BACK'); ?>
        </a>
        <?php if ($this->artifact->isFileBased) : ?>
            <button type="button" class="btn btn-primary plugnmeet-download-artifact"
                    data-artifact-id="<?php echo $this->escape($this->artifact->artifactId); ?>">
                <?php echo Text::_('COM_PLUGNMEET_ARTIFACT_DOWNLOAD'); ?>
            </button>
        <?php endif; ?>
        <?php if ($this->artifact->isAnalytics) : ?>
            <form action="<?php echo Route::_('index.php?option=com_plugnmeet&view=artifacts'); ?>" method="post"
                  class="d-inline">
                <input type="hidden" name="task" value="artifacts.downloadAnalytics"/>
                <input type="hidden" name="artifact_id"
                       value="<?php echo $this->escape($this->artifact->artifactId); ?>"/>
                <?php echo HTMLHelper::_('form.token'); ?>
                <button type="submit" class="btn btn-success">
                    <?php echo Text::_('COM_PLUGNMEET_ARTIFACT_DOWNLOAD_EXCEL'); ?>
                </button>
            </form>
        <?php endif; ?>
        <?php if (!empty($this->artifact->isAiSessionSummary)) : ?>
            <button type="button" class="btn btn-primary download-ai-summary-excel"
                    data-artifact-id="<?php echo htmlspecialchars($this->artifact->artifactId, ENT_QUOTES, 'UTF-8'); ?>">
                <span class="icon-download" aria-hidden="true"></span>
                <?php echo Text::_('COM_PLUGNMEET_DOWNLOAD_EXCEL_REPORT'); ?>
            </button>
        <?php endif; ?>
        <?php if ($this->artifact->isFileBased) : ?>
            <button type="button" class="btn btn-danger plugnmeet-delete-artifact"
                    data-artifact-id="<?php echo $this->escape($this->artifact->artifactId); ?>">
                <?php echo Text::_('COM_PLUGNMEET_ARTIFACT_DELETE'); ?>
            </button>
        <?php endif; ?>
    </div>
</div>

<div class="p-4 gy-5">
    <table class="table table-bordered details">
        <tbody>
        <?php foreach ($this->artifact->details as $detail) : ?>
            <tr>
                <th scope="row" class="w-25"><?php echo $this->escape($detail['label']); ?></th>
                <td><?php echo $this->escape($detail['value']); ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php if (!empty($this->artifact->hasUsageBreakdown)) : ?>
    <div class="p-4 gy-5">
        <h2><?php echo Text::_('COM_PLUGNMEET_AI_SUMMARY_USAGE_BREAKDOWN'); ?></h2>
        <div class="table-responsive">
            <table class="table table-striped align-middle plugnmeet-ai-table">
                <thead>
                <tr>
                    <th scope="col"><?php echo Text::_('COM_PLUGNMEET_AI_SUMMARY_ROLE'); ?></th>
                    <th scope="col" class="text-center"><?php echo Text::_('COM_PLUGNMEET_AI_SUMMARY_PROMPT_TOKENS'); ?></th>
                    <th scope="col" class="text-center"><?php echo Text::_('COM_PLUGNMEET_AI_SUMMARY_COMPLETION_TOKENS'); ?></th>
                    <th scope="col" class="text-center"><?php echo Text::_('COM_PLUGNMEET_AI_SUMMARY_TOTAL_TOKENS'); ?></th>
                    <?php if (!empty($this->artifact->usageBreakdownHasTextItems)) : ?>
                        <th scope="col" class="text-center"><?php echo Text::_('COM_PLUGNMEET_AI_SUMMARY_TEXT_ITEMS'); ?></th>
                    <?php endif; ?>
                    <?php if (!empty($this->artifact->usageBreakdownHasAudio)) : ?>
                        <th scope="col" class="text-center"><?php echo Text::_('COM_PLUGNMEET_AI_SUMMARY_BILLED_AUDIO'); ?></th>
                    <?php endif; ?>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($this->artifact->usageBreakdown as $row) : ?>
                    <tr>
                        <td><?php echo $this->escape($row['role_label']); ?></td>
                        <td class="text-center"><?php echo number_format((int) $row['prompt_tokens']); ?></td>
                        <td class="text-center"><?php echo number_format((int) $row['completion_tokens']); ?></td>
                        <td class="text-center"><?php echo number_format((int) $row['total_tokens']); ?></td>
                        <?php if (!empty($this->artifact->usageBreakdownHasTextItems)) : ?>
                            <td class="text-center"><?php echo $row['has_text_items'] ? number_format((int) $row['text_items']) : '—'; ?></td>
                        <?php endif; ?>
                        <?php if (!empty($this->artifact->usageBreakdownHasAudio)) : ?>
                            <td class="text-center"><?php echo $this->escape($row['audio_formatted'] ?: '—'); ?></td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; ?>
                </tbody>
                <tfoot>
                <tr class="plugnmeet-ai-total-row">
                    <th scope="row"><?php echo Text::_('COM_PLUGNMEET_AI_SUMMARY_TOTAL'); ?></th>
                    <td class="text-center"><?php echo number_format((int) $this->artifact->usageBreakdownTotals['prompt_tokens']); ?></td>
                    <td class="text-center"><?php echo number_format((int) $this->artifact->usageBreakdownTotals['completion_tokens']); ?></td>
                    <td class="text-center"><?php echo number_format((int) $this->artifact->usageBreakdownTotals['total_tokens']); ?></td>
                    <?php if (!empty($this->artifact->usageBreakdownHasTextItems)) : ?>
                        <td class="text-center"><?php echo number_format((int) $this->artifact->usageBreakdownTotals['text_items']); ?></td>
                    <?php endif; ?>
                    <?php if (!empty($this->artifact->usageBreakdownHasAudio)) : ?>
                        <td class="text-center"><?php echo $this->escape($this->artifact->usageBreakdownTotals['audio_formatted']); ?></td>
                    <?php endif; ?>
                </tr>
                </tfoot>
            </table>
        </div>
        <?php if (!empty($this->artifact->hasUsageBillingNote)) : ?>
            <p class="text-muted small"><?php echo Text::_('COM_PLUGNMEET_AI_SUMMARY_BILLING_NOTE_TEXT'); ?></p>
        <?php endif; ?>
    </div>
<?php endif; ?>

<?php if ($this->artifact->isAnalytics && $this->artifact->analytics) : ?>
    <div class="p-4 gy-5">
        <h2><?php echo Text::_('COM_PLUGNMEET_ARTIFACT_ROOM_ANALYTICS'); ?></h2>
        <table class="table table-bordered">
            <tbody>
            <?php foreach ($this->artifact->analytics['roomDetails'] as $detail) : ?>
                <tr>
                    <th scope="row" class="w-25"><?php echo $this->escape($detail['label']); ?></th>
                    <td><?php echo $this->escape($detail['value']); ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <?php if ($this->artifact->analytics['hasUsers']) : ?>
        <div class="p-4 gy-5">

            <h2><?php echo Text::_('COM_PLUGNMEET_ARTIFACT_USER_ANALYTICS'); ?></h2>
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                    <tr>
                        <?php foreach ($this->artifact->analytics['userHeaders'] as $header) : ?>
                            <th><?php echo $this->escape($header); ?></th>
                        <?php endforeach; ?>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($this->artifact->analytics['userRows'] as $row) : ?>
                        <tr>
                            <?php foreach ($row['data'] as $cell) : ?>
                                <td><?php echo $cell['value']; ?></td>
                            <?php endforeach; ?>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>
<?php endif; ?>

<?php if ($this->artifact->isMeetingSummary) : ?>
    <div class="p-4 gy-5">
        <h2><?php echo Text::_('COM_PLUGNMEET_ARTIFACT_MEETING_SUMMARY'); ?></h2>
        <div class="plugnmeet-meeting-summary">
            <?php if ('' === trim((string) $this->artifact->meetingSummaryContent)) : ?>
                <div class="alert alert-warning">
                    <?php echo Text::_('COM_PLUGNMEET_ARTIFACT_MEETING_SUMMARY_UNAVAILABLE'); ?>
                    <?php if ('' !== trim((string) ($this->artifact->meetingSummaryError ?? ''))) : ?>
                        <?php echo $this->escape($this->artifact->meetingSummaryError); ?>
                    <?php endif; ?>
                </div>
            <?php else : ?>
                <?php echo $this->artifact->meetingSummaryContent; ?>
            <?php endif; ?>
        </div>
    </div>
<?php endif; ?>

<?php if (!empty($this->artifact->isAiSessionSummary)) : ?>
    <?php echo $this->loadTemplate('aisummary'); ?>
<?php endif; ?>
