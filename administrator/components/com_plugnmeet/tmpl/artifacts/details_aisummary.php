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

use Joomla\CMS\Language\Text;

$ai = $this->artifact->aiSummary ?? null;
$e  = function ($value) {
	return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};

if (empty($ai)) :
	?>
	<div class="p-4 gy-5">
		<div class="alert alert-warning">
			<?php echo Text::_('COM_PLUGNMEET_AI_SUMMARY_UNAVAILABLE'); ?>
			<?php if ('' !== trim((string) ($this->artifact->aiSummaryError ?? ''))) : ?>
				<?php echo $e($this->artifact->aiSummaryError); ?>
			<?php endif; ?>
		</div>
	</div>
	<?php
	return;
endif;

$stats = array(
	array('label' => Text::_('COM_PLUGNMEET_AI_SUMMARY_DURATION'), 'value' => (int) $ai['duration_minutes'] > 0 ? Text::sprintf('COM_PLUGNMEET_AI_SUMMARY_MINUTES', (int) $ai['duration_minutes']) : '—'),
	array('label' => Text::_('COM_PLUGNMEET_AI_SUMMARY_TURNS'), 'value' => (int) $ai['turn_count']),
	array('label' => Text::_('COM_PLUGNMEET_AI_SUMMARY_STARTED_AT'), 'value' => '' !== $ai['started_at'] ? $ai['started_at'] : '—'),
	array('label' => Text::_('COM_PLUGNMEET_AI_SUMMARY_ENDED_AT'), 'value' => '' !== $ai['ended_at'] ? $ai['ended_at'] : '—'),
	array('label' => Text::_('COM_PLUGNMEET_AI_SUMMARY_END_REASON'), 'value' => '' !== $ai['end_reason'] ? $ai['end_reason'] : '—'),
	array('label' => Text::_('COM_PLUGNMEET_AI_SUMMARY_OFF_TOPIC_REDIRECTS'), 'value' => (int) $ai['off_topic_redirects']),
);

$chipGroups = array(
	array('label' => Text::_('COM_PLUGNMEET_AI_SUMMARY_CONCEPTS_MASTERED'), 'items' => $ai['concepts_mastered'], 'class' => 'bg-success'),
	array('label' => Text::_('COM_PLUGNMEET_AI_SUMMARY_CONCEPTS_PRACTICED'), 'items' => $ai['concepts_practiced'], 'class' => 'bg-info text-dark'),
	array('label' => Text::_('COM_PLUGNMEET_AI_SUMMARY_STRUGGLED_WITH'), 'items' => $ai['struggled_with'], 'class' => 'bg-warning text-dark'),
	array('label' => Text::_('COM_PLUGNMEET_AI_SUMMARY_VOCABULARY'), 'items' => $ai['vocabulary'], 'class' => 'bg-secondary'),
);
?>
<div class="p-4 gy-5 plugnmeet-ai-report">
	<h2 class="plugnmeet-ai-report-title"><?php echo Text::_('COM_PLUGNMEET_AI_REPORT'); ?></h2>

	<div class="card plugnmeet-ai-card plugnmeet-ai-header-card">
		<div class="card-body">
			<div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
				<div class="plugnmeet-ai-identity">
					<h3 class="plugnmeet-ai-student mb-1"><?php echo $e($ai['student_name']); ?></h3>
					<?php if ('' !== $ai['ex_user_id']) : ?>
						<div class="plugnmeet-ai-meta">
							<?php echo $e(Text::sprintf('COM_PLUGNMEET_AI_SUMMARY_USER_ID_VALUE', $ai['ex_user_id'])); ?>
						</div>
					<?php endif; ?>
					<div class="plugnmeet-ai-meta">
						<?php echo $e($ai['agent_name']); ?>
						<?php if ('' !== $ai['topic']) : ?>
							<span class="plugnmeet-ai-dot" aria-hidden="true">&middot;</span>
							<?php echo $e($ai['topic']); ?>
						<?php endif; ?>
					</div>
				</div>
				<div class="d-flex flex-column align-items-end gap-2">
					<div class="plugnmeet-ai-score">
						<span class="plugnmeet-ai-score-value"><?php echo (int) $ai['overall_score']; ?>%</span>
						<span class="plugnmeet-ai-score-label"><?php echo Text::_('COM_PLUGNMEET_AI_SUMMARY_OVERALL_SCORE'); ?></span>
					</div>
					<?php if ('' !== $ai['mastery_level'] || '' !== $ai['participation_level']) : ?>
						<div class="plugnmeet-ai-badges justify-content-end">
							<?php if ('' !== $ai['mastery_level']) : ?>
								<span class="badge <?php echo $e($ai['mastery_badge_class']); ?>">
									<?php echo $e($ai['mastery_level']); ?>
								</span>
							<?php endif; ?>
							<?php if ('' !== $ai['participation_level']) : ?>
								<span class="badge bg-secondary">
									<?php echo $e(Text::sprintf('COM_PLUGNMEET_AI_SUMMARY_PARTICIPATION_VALUE', $ai['participation_level'])); ?>
								</span>
							<?php endif; ?>
						</div>
					<?php endif; ?>
				</div>
			</div>

			<div class="row row-cols-2 row-cols-md-3 g-2 plugnmeet-ai-stats mt-3">
				<?php foreach ($stats as $stat) : ?>
					<div class="col">
						<div class="plugnmeet-ai-stat">
							<div class="plugnmeet-ai-stat-value"><?php echo $e($stat['value']); ?></div>
							<div class="plugnmeet-ai-stat-label"><?php echo $e($stat['label']); ?></div>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</div>

	<?php if ('' !== $ai['narrative_summary']) : ?>
		<div class="card plugnmeet-ai-card">
			<div class="card-body">
				<h3 class="plugnmeet-ai-heading"><?php echo Text::_('COM_PLUGNMEET_AI_SUMMARY_NARRATIVE'); ?></h3>
				<p class="plugnmeet-ai-text"><?php echo nl2br($e($ai['narrative_summary'])); ?></p>
			</div>
		</div>
	<?php endif; ?>

	<?php if ('' !== $ai['rubric_notes']) : ?>
		<div class="card plugnmeet-ai-card">
			<div class="card-body">
				<h3 class="plugnmeet-ai-heading"><?php echo Text::_('COM_PLUGNMEET_AI_SUMMARY_RUBRIC_NOTES'); ?></h3>
				<p class="plugnmeet-ai-text"><?php echo nl2br($e($ai['rubric_notes'])); ?></p>
			</div>
		</div>
	<?php endif; ?>

	<?php if (!empty($ai['has_what_was_covered'])) : ?>
		<div class="card plugnmeet-ai-card">
			<div class="card-body">
				<h3 class="plugnmeet-ai-heading"><?php echo Text::_('COM_PLUGNMEET_AI_SUMMARY_WHAT_COVERED'); ?></h3>

				<div class="plugnmeet-ai-chip-group">
					<?php foreach ($ai['what_was_covered'] as $covered) : ?>
						<span class="badge bg-info text-dark"><?php echo $e($covered); ?></span>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
	<?php endif; ?>

	<?php if (!empty($ai['has_completed_activities'])) : ?>
		<div class="card plugnmeet-ai-card">
			<div class="card-body">
				<h3 class="plugnmeet-ai-heading"><?php echo Text::_('COM_PLUGNMEET_AI_SUMMARY_COMPLETED_ACTIVITIES'); ?></h3>

				<div class="table-responsive">
					<table class="table table-striped align-middle plugnmeet-ai-table">
						<thead>
						<tr>
							<th scope="col"><?php echo Text::_('COM_PLUGNMEET_AI_SUMMARY_ACTIVITY_TITLE'); ?></th>
							<th scope="col"><?php echo Text::_('COM_PLUGNMEET_AI_SUMMARY_ACTIVITY_SURFACE'); ?></th>
							<th scope="col"><?php echo Text::_('COM_PLUGNMEET_AI_SUMMARY_AGENT_DID'); ?></th>
							<th scope="col"><?php echo Text::_('COM_PLUGNMEET_AI_SUMMARY_PARTICIPANT_DID'); ?></th>
							<th scope="col"><?php echo Text::_('COM_PLUGNMEET_AI_SUMMARY_OUTCOME'); ?></th>
						</tr>
						</thead>
						<tbody>
						<?php foreach ($ai['completed_activities'] as $activity) : ?>
							<tr>
								<td><?php echo $e($activity['title']); ?></td>
								<td><?php echo $e($activity['surface']); ?></td>
								<td><?php echo $e($activity['what_agent_did']); ?></td>
								<td><?php echo $e($activity['what_participant_did']); ?></td>
								<td><?php echo $e($activity['outcome']); ?></td>
							</tr>
						<?php endforeach; ?>
						</tbody>
					</table>
				</div>
			</div>
		</div>
	<?php endif; ?>

	<?php if (!empty($ai['has_stopping_point'])) : ?>
		<div class="card plugnmeet-ai-card">
			<div class="card-body">
				<h3 class="plugnmeet-ai-heading"><?php echo Text::_('COM_PLUGNMEET_AI_SUMMARY_STOPPING_POINT'); ?></h3>

				<?php if ('' !== $ai['last_completed_activity']) : ?>
					<p class="plugnmeet-ai-text mb-2">
						<strong><?php echo Text::_('COM_PLUGNMEET_AI_SUMMARY_LAST_COMPLETED'); ?>:</strong>
						<?php echo nl2br($e($ai['last_completed_activity'])); ?>
					</p>
				<?php endif; ?>

				<?php if ('' !== $ai['active_activity_at_stop']) : ?>
					<p class="plugnmeet-ai-text mb-2">
						<strong><?php echo Text::_('COM_PLUGNMEET_AI_SUMMARY_ACTIVE_AT_STOP'); ?>:</strong>
						<?php echo nl2br($e($ai['active_activity_at_stop'])); ?>
					</p>
				<?php endif; ?>

				<?php if ('' !== $ai['exact_stopping_point']) : ?>
					<p class="plugnmeet-ai-text mb-2">
						<strong><?php echo Text::_('COM_PLUGNMEET_AI_SUMMARY_EXACT_STOPPING_POINT'); ?>:</strong>
						<?php echo nl2br($e($ai['exact_stopping_point'])); ?>
					</p>
				<?php endif; ?>
			</div>
		</div>
	<?php endif; ?>

	<?php if (!empty($ai['has_open_loops'])) : ?>
		<div class="card plugnmeet-ai-card">
			<div class="card-body">
				<h3 class="plugnmeet-ai-heading"><?php echo Text::_('COM_PLUGNMEET_AI_SUMMARY_OPEN_QUESTIONS'); ?></h3>

				<div class="plugnmeet-ai-chip-group">
					<?php foreach ($ai['open_questions_or_loops'] as $loop) : ?>
						<span class="badge bg-warning text-dark"><?php echo $e($loop); ?></span>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
	<?php endif; ?>

	<?php if ('' !== $ai['next_session_focus'] || '' !== $ai['recommended_warm_up'] || !empty($ai['unfinished_subtopics'])
		|| '' !== $ai['next_concrete_action'] || !empty($ai['next_step_success_criteria']) || !empty($ai['next_session_plan'])) : ?>
		<div class="card plugnmeet-ai-card">
			<div class="card-body">
				<h3 class="plugnmeet-ai-heading"><?php echo Text::_('COM_PLUGNMEET_AI_SUMMARY_NEXT_SESSION_PLAN'); ?></h3>

				<?php if ('' !== $ai['next_session_focus']) : ?>
					<p class="plugnmeet-ai-text mb-2">
						<strong><?php echo Text::_('COM_PLUGNMEET_AI_SUMMARY_NEXT_FOCUS'); ?>:</strong>
						<?php echo $e($ai['next_session_focus']); ?>
					</p>
				<?php endif; ?>

				<?php if ('' !== $ai['recommended_warm_up']) : ?>
					<p class="plugnmeet-ai-text mb-2">
						<strong><?php echo Text::_('COM_PLUGNMEET_AI_SUMMARY_WARM_UP'); ?>:</strong>
						<?php echo $e($ai['recommended_warm_up']); ?>
					</p>
				<?php endif; ?>

				<?php if (!empty($ai['unfinished_subtopics'])) : ?>
					<div class="plugnmeet-ai-chip-group">
						<span class="plugnmeet-ai-chip-label"><?php echo Text::_('COM_PLUGNMEET_AI_SUMMARY_UNFINISHED_SUBTOPICS'); ?></span>
						<?php foreach ($ai['unfinished_subtopics'] as $subtopic) : ?>
							<span class="badge bg-warning text-dark"><?php echo $e($subtopic); ?></span>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>

				<?php if ('' !== $ai['next_concrete_action']) : ?>
					<p class="plugnmeet-ai-text mt-2 mb-2">
						<strong><?php echo Text::_('COM_PLUGNMEET_AI_SUMMARY_NEXT_ACTION'); ?>:</strong>
						<?php echo nl2br($e($ai['next_concrete_action'])); ?>
					</p>
				<?php endif; ?>

				<?php if (!empty($ai['next_step_success_criteria'])) : ?>
					<div class="plugnmeet-ai-chip-group">
						<span class="plugnmeet-ai-chip-label"><?php echo Text::_('COM_PLUGNMEET_AI_SUMMARY_NEXT_STEP_CRITERIA'); ?></span>
						<?php foreach ($ai['next_step_success_criteria'] as $criteria) : ?>
							<span class="badge bg-success"><?php echo $e($criteria); ?></span>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>

				<?php if (!empty($ai['next_session_plan'])) : ?>
					<div class="table-responsive mt-3">
						<table class="table table-striped align-middle plugnmeet-ai-table">
							<thead>
							<tr>
								<th scope="col" class="text-center"><?php echo Text::_('COM_PLUGNMEET_AI_SUMMARY_PLAN_ORDER'); ?></th>
								<th scope="col"><?php echo Text::_('COM_PLUGNMEET_AI_SUMMARY_PLAN_OBJECTIVE'); ?></th>
								<th scope="col"><?php echo Text::_('COM_PLUGNMEET_AI_SUMMARY_PLAN_ACTIVITY'); ?></th>
								<th scope="col"><?php echo Text::_('COM_PLUGNMEET_AI_SUMMARY_SUCCESS_CRITERIA'); ?></th>
							</tr>
							</thead>
							<tbody>
							<?php foreach ($ai['next_session_plan'] as $step) : ?>
								<tr>
									<td class="text-center"><?php echo (int) $step['order']; ?></td>
									<td><?php echo $e($step['objective']); ?></td>
									<td><?php echo $e($step['activity']); ?></td>
									<td><?php echo $e($step['success_criteria']); ?></td>
								</tr>
							<?php endforeach; ?>
							</tbody>
						</table>
					</div>
				<?php endif; ?>
			</div>
		</div>
	<?php endif; ?>

	<?php
	$hasChips = false;

	foreach ($chipGroups as $group)
	{
		if (!empty($group['items']))
		{
			$hasChips = true;
			break;
		}
	}
	?>

	<?php if ($hasChips) : ?>
		<div class="card plugnmeet-ai-card">
			<div class="card-body">
				<h3 class="plugnmeet-ai-heading"><?php echo Text::_('COM_PLUGNMEET_AI_SUMMARY_CONCEPTS'); ?></h3>

				<?php foreach ($chipGroups as $group) : ?>
					<?php if (empty($group['items'])) : ?>
						<?php continue; ?>
					<?php endif; ?>
					<div class="plugnmeet-ai-chip-group">
						<span class="plugnmeet-ai-chip-label"><?php echo $e($group['label']); ?></span>
						<?php foreach ($group['items'] as $item) : ?>
							<span class="badge <?php echo $e($group['class']); ?>"><?php echo $e($item); ?></span>
						<?php endforeach; ?>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	<?php endif; ?>

	<div class="card plugnmeet-ai-card">
		<div class="card-body">
			<h3 class="plugnmeet-ai-heading"><?php echo Text::_('COM_PLUGNMEET_AI_SUMMARY_QUIZ_EVALUATION'); ?></h3>

			<?php if (!empty($ai['quiz_questions'])) : ?>
				<div class="table-responsive">
					<table class="table table-striped align-middle plugnmeet-ai-table">
						<thead>
						<tr>
							<th scope="col"><?php echo Text::_('COM_PLUGNMEET_AI_SUMMARY_QUESTION'); ?></th>
							<th scope="col"><?php echo Text::_('COM_PLUGNMEET_AI_SUMMARY_CORRECT_OPTION'); ?></th>
							<th scope="col" class="text-center"><?php echo Text::_('COM_PLUGNMEET_AI_SUMMARY_VOTES'); ?></th>
							<th scope="col" class="text-center"><?php echo Text::_('COM_PLUGNMEET_AI_SUMMARY_CORRECT_VOTES'); ?></th>
							<th scope="col" class="text-center"><?php echo Text::_('COM_PLUGNMEET_AI_SUMMARY_PASSED'); ?></th>
						</tr>
						</thead>
						<tbody>
						<?php foreach ($ai['quiz_questions'] as $question) : ?>
							<tr>
								<td><?php echo $e($question['question']); ?></td>
								<td><?php echo $e($question['correct_option']); ?></td>
								<td class="text-center"><?php echo (int) $question['total_votes']; ?></td>
								<td class="text-center"><?php echo (int) $question['correct_votes']; ?></td>
								<td class="text-center">
									<?php if ($question['passed']) : ?>
										<span class="badge bg-success"><?php echo Text::_('COM_PLUGNMEET_YES'); ?></span>
									<?php else : ?>
										<span class="badge bg-danger"><?php echo Text::_('COM_PLUGNMEET_NO'); ?></span>
									<?php endif; ?>
								</td>
							</tr>
						<?php endforeach; ?>
						</tbody>
					</table>
				</div>
			<?php else : ?>
				<p class="plugnmeet-ai-empty"><?php echo Text::_('COM_PLUGNMEET_AI_SUMMARY_NO_DATA'); ?></p>
			<?php endif; ?>
		</div>
	</div>

	<div class="card plugnmeet-ai-card">
		<div class="card-body">
			<h3 class="plugnmeet-ai-heading"><?php echo Text::_('COM_PLUGNMEET_AI_SUMMARY_PROGRESS_LOG'); ?></h3>

			<?php if (!empty($ai['progress_log'])) : ?>
				<div class="table-responsive">
					<table class="table table-striped align-middle plugnmeet-ai-table">
						<thead>
						<tr>
							<th scope="col"><?php echo Text::_('COM_PLUGNMEET_AI_SUMMARY_CONCEPT'); ?></th>
							<th scope="col" class="text-center"><?php echo Text::_('COM_PLUGNMEET_AI_SUMMARY_STATUS'); ?></th>
							<th scope="col"><?php echo Text::_('COM_PLUGNMEET_AI_SUMMARY_NOTES'); ?></th>
						</tr>
						</thead>
						<tbody>
						<?php foreach ($ai['progress_log'] as $entry) : ?>
							<tr>
								<td><?php echo $e($entry['concept']); ?></td>
								<td class="text-center">
									<?php if ('' !== $entry['status']) : ?>
										<span class="badge <?php echo $e($entry['status_badge_class']); ?>"><?php echo $e($entry['status']); ?></span>
									<?php else : ?>
										—
									<?php endif; ?>
								</td>
								<td><?php echo $e($entry['notes']); ?></td>
							</tr>
						<?php endforeach; ?>
						</tbody>
					</table>
				</div>
			<?php else : ?>
				<p class="plugnmeet-ai-empty"><?php echo Text::_('COM_PLUGNMEET_AI_SUMMARY_NO_DATA'); ?></p>
			<?php endif; ?>
		</div>
	</div>

	<div class="card plugnmeet-ai-card">
		<div class="card-body">
			<h3 class="plugnmeet-ai-heading"><?php echo Text::_('COM_PLUGNMEET_AI_SUMMARY_WORKSPACE_ACTIVITY'); ?></h3>

			<div class="plugnmeet-ai-chip-group">
				<span class="plugnmeet-ai-chip-label"><?php echo Text::_('COM_PLUGNMEET_AI_SUMMARY_WHITEBOARD'); ?></span>
				<span class="badge <?php echo $ai['whiteboard_used'] ? 'bg-success' : 'bg-secondary'; ?>">
					<?php echo $ai['whiteboard_used'] ? Text::_('COM_PLUGNMEET_AI_SUMMARY_USED') : Text::_('COM_PLUGNMEET_AI_SUMMARY_NOT_USED'); ?>
				</span>
				<span class="plugnmeet-ai-chip-label"><?php echo Text::_('COM_PLUGNMEET_AI_SUMMARY_NOTEPAD'); ?></span>
				<span class="badge <?php echo $ai['notepad_used'] ? 'bg-success' : 'bg-secondary'; ?>">
					<?php echo $ai['notepad_used'] ? Text::_('COM_PLUGNMEET_AI_SUMMARY_USED') : Text::_('COM_PLUGNMEET_AI_SUMMARY_NOT_USED'); ?>
				</span>
			</div>

			<?php if (!empty($ai['tools_used'])) : ?>
				<div class="plugnmeet-ai-chip-group">
					<span class="plugnmeet-ai-chip-label"><?php echo Text::_('COM_PLUGNMEET_AI_SUMMARY_TOOLS_USED'); ?></span>
					<?php foreach ($ai['tools_used'] as $tool) : ?>
						<span class="badge bg-info text-dark"><?php echo $e($tool['name'] . ' (' . (int) $tool['count'] . ')'); ?></span>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
	</div>

	<div class="card plugnmeet-ai-card">
		<div class="card-body">
			<h3 class="plugnmeet-ai-heading"><?php echo Text::_('COM_PLUGNMEET_AI_SUMMARY_TOKEN_USAGE'); ?></h3>

			<?php if (!empty($ai['usage_rows'])) : ?>
				<div class="table-responsive">
					<table class="table table-striped align-middle plugnmeet-ai-table">
						<thead>
						<tr>
							<th scope="col"><?php echo Text::_('COM_PLUGNMEET_AI_SUMMARY_ROLE'); ?></th>
							<th scope="col" class="text-center"><?php echo Text::_('COM_PLUGNMEET_AI_SUMMARY_PROMPT_TOKENS'); ?></th>
							<th scope="col" class="text-center"><?php echo Text::_('COM_PLUGNMEET_AI_SUMMARY_COMPLETION_TOKENS'); ?></th>
							<th scope="col" class="text-center"><?php echo Text::_('COM_PLUGNMEET_AI_SUMMARY_TOTAL_TOKENS'); ?></th>
							<?php if (!empty($ai['has_usage_text_items'])) : ?>
								<th scope="col" class="text-center"><?php echo Text::_('COM_PLUGNMEET_AI_SUMMARY_TEXT_ITEMS'); ?></th>
							<?php endif; ?>
							<?php if (!empty($ai['has_usage_audio'])) : ?>
								<th scope="col" class="text-center"><?php echo Text::_('COM_PLUGNMEET_AI_SUMMARY_BILLED_AUDIO'); ?></th>
							<?php endif; ?>
							<th scope="col" class="text-center"><?php echo Text::_('COM_PLUGNMEET_AI_SUMMARY_ESTIMATED_COST'); ?></th>
						</tr>
						</thead>
						<tbody>
						<?php foreach ($ai['usage_rows'] as $row) : ?>
							<tr>
								<td><?php echo $e($row['role_label']); ?></td>
								<td class="text-center"><?php echo number_format((int) $row['prompt_tokens']); ?></td>
								<td class="text-center"><?php echo number_format((int) $row['completion_tokens']); ?></td>
								<td class="text-center"><?php echo number_format((int) $row['total_tokens']); ?></td>
								<?php if (!empty($ai['has_usage_text_items'])) : ?>
									<td class="text-center"><?php echo $e($row['text_items_formatted'] ?: '—'); ?></td>
								<?php endif; ?>
								<?php if (!empty($ai['has_usage_audio'])) : ?>
									<td class="text-center"><?php echo $e($row['audio_formatted'] ?: '—'); ?></td>
								<?php endif; ?>
								<td class="text-center"><?php echo $e($row['cost']); ?></td>
							</tr>
						<?php endforeach; ?>
						</tbody>
						<tfoot>
						<tr class="plugnmeet-ai-total-row">
							<th scope="row"><?php echo Text::_('COM_PLUGNMEET_AI_SUMMARY_TOTAL'); ?></th>
							<td class="text-center"><?php echo number_format((int) $ai['total_input_tokens']); ?></td>
							<td class="text-center"><?php echo number_format((int) $ai['total_output_tokens']); ?></td>
							<td class="text-center"><?php echo number_format((int) $ai['total_tokens']); ?></td>
							<?php if (!empty($ai['has_usage_text_items'])) : ?>
								<td class="text-center"><?php echo number_format((int) $ai['usage_total_text_items']); ?></td>
							<?php endif; ?>
							<?php if (!empty($ai['has_usage_audio'])) : ?>
								<td class="text-center"><?php echo $e($ai['usage_total_audio_formatted']); ?></td>
							<?php endif; ?>
							<td class="text-center"><?php echo $e($ai['total_estimated_cost']); ?></td>
						</tr>
						</tfoot>
					</table>
				</div>
			<?php else : ?>
				<p class="plugnmeet-ai-empty"><?php echo Text::_('COM_PLUGNMEET_AI_SUMMARY_NO_DATA'); ?></p>
			<?php endif; ?>

			<?php if (!empty($ai['has_grand_total'])) : ?>
				<p class="mb-1"><strong><?php echo Text::_('COM_PLUGNMEET_AI_SUMMARY_GRAND_TOTAL'); ?>:</strong> <?php echo $e($ai['grand_total_estimated_cost']); ?></p>
			<?php endif; ?>

			<?php if (!empty($ai['has_unpriced_usage'])) : ?>
				<p class="text-muted small mb-0"><?php echo Text::_('COM_PLUGNMEET_AI_SUMMARY_BILLING_NOTE_TEXT'); ?></p>
			<?php endif; ?>
		</div>
	</div>

	<div class="card plugnmeet-ai-card">
		<div class="card-body">
			<h3 class="plugnmeet-ai-heading"><?php echo Text::_('COM_PLUGNMEET_AI_SUMMARY_AVATAR_USAGE'); ?></h3>

			<?php if (!empty($ai['has_avatar_usage'])) : ?>
				<div class="row row-cols-2 row-cols-md-3 g-2 plugnmeet-ai-stats">
					<div class="col">
						<div class="plugnmeet-ai-stat">
							<div class="plugnmeet-ai-stat-value"><?php echo $e($ai['avatar_duration_formatted']); ?></div>
							<div class="plugnmeet-ai-stat-label"><?php echo Text::_('COM_PLUGNMEET_AI_SUMMARY_AVATAR_DURATION'); ?></div>
						</div>
					</div>
					<?php if ('' !== $ai['avatar_provider']) : ?>
						<div class="col">
							<div class="plugnmeet-ai-stat">
								<div class="plugnmeet-ai-stat-value"><?php echo $e($ai['avatar_provider']); ?></div>
								<div class="plugnmeet-ai-stat-label"><?php echo Text::_('COM_PLUGNMEET_AI_SUMMARY_AVATAR_PROVIDER'); ?></div>
							</div>
						</div>
					<?php endif; ?>
					<?php if ('' !== $ai['avatar_id']) : ?>
						<div class="col">
							<div class="plugnmeet-ai-stat">
								<div class="plugnmeet-ai-stat-value"><?php echo $e($ai['avatar_id']); ?></div>
								<div class="plugnmeet-ai-stat-label"><?php echo Text::_('COM_PLUGNMEET_AI_SUMMARY_AVATAR_ID'); ?></div>
							</div>
						</div>
					<?php endif; ?>
					<?php if ('' !== $ai['avatar_started_at']) : ?>
						<div class="col">
							<div class="plugnmeet-ai-stat">
								<div class="plugnmeet-ai-stat-value"><?php echo $e($ai['avatar_started_at']); ?></div>
								<div class="plugnmeet-ai-stat-label"><?php echo Text::_('COM_PLUGNMEET_AI_SUMMARY_AVATAR_STARTED_AT'); ?></div>
							</div>
						</div>
					<?php endif; ?>
					<?php if ('' !== $ai['avatar_ended_at']) : ?>
						<div class="col">
							<div class="plugnmeet-ai-stat">
								<div class="plugnmeet-ai-stat-value"><?php echo $e($ai['avatar_ended_at']); ?></div>
								<div class="plugnmeet-ai-stat-label"><?php echo Text::_('COM_PLUGNMEET_AI_SUMMARY_AVATAR_ENDED_AT'); ?></div>
							</div>
						</div>
					<?php endif; ?>
					<?php if ('' !== $ai['avatar_estimated_cost']) : ?>
						<div class="col">
							<div class="plugnmeet-ai-stat">
								<div class="plugnmeet-ai-stat-value"><?php echo $e($ai['avatar_estimated_cost']); ?></div>
								<div class="plugnmeet-ai-stat-label"><?php echo Text::_('COM_PLUGNMEET_AI_SUMMARY_AVATAR_ESTIMATED_COST'); ?></div>
							</div>
						</div>
					<?php endif; ?>
				</div>
			<?php else : ?>
				<p class="plugnmeet-ai-empty"><?php echo Text::_('COM_PLUGNMEET_AI_SUMMARY_AVATAR_NOT_USED'); ?></p>
			<?php endif; ?>
		</div>
	</div>
</div>
