<?php
/**
 * @package TinyPortal
 * @version 3.1.0
 * @author @rjen - https://www.tinyportal.net
 * @founder Bloc
 * @license MPL 2.0
 *
 * The contents of this file are subject to the Mozilla Public License Version 2.0
 * (the "License"); you may not use this package except in compliance with
 * the License. You may obtain a copy of the License at
 * http://www.mozilla.org/MPL/
 *
 * Copyright (C) - The TinyPortal Team
 *
 */

function template_tp_publication_schedule(array $stored, string $prefix, bool $allowYearly = true)
{
	global $txt, $modSettings, $user_info;

	$publicationFormat = \TinyPortal\Util::PUBLICATION_DATE_FORMAT;
	$userTimezone = \TinyPortal\Publication::userTimezone();
	$userTimezoneName = htmlspecialchars($userTimezone->getName(), ENT_QUOTES, 'UTF-8');
	$forumTimezoneName = htmlspecialchars(\TinyPortal\Publication::forumTimezone()->getName(), ENT_QUOTES, 'UTF-8');
	$publicationMode = $allowYearly && (!empty($stored['pub_yearly_start']) || !empty($stored['pub_yearly_end']))
		? 'yearly'
		: (!empty($stored['pub_start']) || !empty($stored['pub_end']) ? 'once' : 'always');
	$dateParts = ['month' => 12, 'day' => 31];
	foreach ([$user_info['time_format'] ?? '', $modSettings['time_format'] ?? ''] as $dateFormat) {
		// Expand date shortcuts and ignore literal percent signs.
		$dateFormat = strtr($dateFormat, ['%%' => '', '%F' => '%Y-%m-%d', '%D' => '%m/%d/%y']);
		$monthPosition = preg_match('/%[-_0]?[bBhm]/', $dateFormat, $month, PREG_OFFSET_CAPTURE);
		$dayPosition = preg_match('/%[-_0]?[de]/', $dateFormat, $day, PREG_OFFSET_CAPTURE);
		if ($monthPosition && $dayPosition) {
			if ($day[0][1] < $month[0][1]) {
				$dateParts = array_reverse($dateParts, true);
			}
			break;
		}
	}

	$onceBounds = [];
	$yearlyBounds = [];
	$savedBounds = [];
	foreach (['start', 'end'] as $bound) {
		$onceDate = empty($stored['pub_' . $bound])
			? null
			: (new \DateTimeImmutable('@' . $stored['pub_' . $bound]))->setTimezone($userTimezone);
		$onceBounds[$bound] = $onceDate === null ? '' : $onceDate->format($publicationFormat);
		$yearlyBounds[$bound] = [];
		$value = $stored['pub_yearly_' . $bound] ?? '';
		if (is_string($value)) {
			preg_match('/\A([0-9]{2})-([0-9]{2}) ((?:[01][0-9]|2[0-3]):[0-5][0-9])\z/', $value, $yearlyBounds[$bound]);
		}

		if ($publicationMode === 'once') {
			$savedBounds[$bound] = $onceBounds[$bound] === ''
				? $txt['tp-publication-no-limit']
				: $onceDate->format('Y-m-d H:i T (P)');
		}
		elseif ($publicationMode === 'yearly') {
			$savedBounds[$bound] = $txt['tp-publication-invalid-value'];
			if ($yearlyBounds[$bound]) {
				[, $month, $day, $time] = $yearlyBounds[$bound];
				if (checkdate((int) $month, (int) $day, 2000)) {
					$month = $txt['months'][(int) $month] ?? $month;
					$savedBounds[$bound] = (array_key_first($dateParts) === 'day' ? $day . ' ' . $month : $month . ' ' . $day) . ' ' . $time;
				}
			}
		}
	}

	echo '
				<div data-tp-publication-form>
					<div class="infobox">
						<span class="tp-strong">', $txt['tp-publication-saved'], '</span> ', $txt['tp-publication-' . $publicationMode];
	foreach ($savedBounds as $bound => $value) {
		echo '<br>', $txt['tp-publication-' . $bound], ' ', htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8', false);
	}
	echo '
					</div>
					<dl class="tp_title settings">
					<dt id="', $prefix, 'pub_mode_label">', $txt['tp-publication-mode'], '</dt>
					<dd role="radiogroup" aria-labelledby="', $prefix, 'pub_mode_label">';
	foreach ($allowYearly ? ['always', 'once', 'yearly'] : ['always', 'once'] as $mode) {
		echo '
						<label><input type="radio" name="', $prefix, 'pub_mode" data-tp-publication-mode value="', $mode, '"', $publicationMode === $mode ? ' checked' : '', '> ', $txt['tp-publication-' . $mode], '</label><br>';
	}
	echo '
					</dd>
					</dl>
					<div data-tp-publication="once">
						<input type="hidden" name="', $prefix, 'pub_timezone" value="', $userTimezoneName, '">
						<p class="smalltext">', sprintf($txt['tp-publication-timezone'], $userTimezoneName), '</p>
						<dl class="tp_title settings">';
	foreach ($onceBounds as $bound => $value) {
		$field = $prefix . 'pub_' . $bound;
		echo '
							<dt><label for="', $field, '">', $txt['tp-publication-' . $bound], '</label></dt>
							<dd>
								<input type="datetime-local" id="', $field, '" name="', $field, '" value="', $value, '">
								<select name="', $field, '_occurrence" aria-label="', htmlspecialchars(sprintf($txt['tp-publication-occurrence-label'], $txt['tp-publication-' . $bound]), ENT_QUOTES, 'UTF-8'), '">
									<option value="">', $txt['tp-publication-occurrence-default'], '</option>
									<option value="first">', $txt['tp-publication-occurrence-first'], '</option>
									<option value="last">', $txt['tp-publication-occurrence-last'], '</option>
								</select>
							</dd>';
	}
	echo '
						</dl>
						<p class="smalltext">', $txt['tp-publication-help'], '</p>
					</div>';
	if (!$allowYearly) {
		echo '<p class="smalltext">', $txt['tp-article-yearly-upgrade'], '</p></div>';
		return;
	}
	echo '
					<div data-tp-publication="yearly">
						<p class="smalltext">', sprintf($txt['tp-publication-timezone'], $forumTimezoneName), '</p>
						<dl class="tp_title settings">';
	foreach (['start', 'end'] as $bound) {
		$field = $prefix . 'pub_yearly_' . $bound;
		$parts = $yearlyBounds[$bound];

		echo '
					<dt id="', $field, '_label">', $txt['tp-publication-' . $bound], '</dt>
					<dd data-tp-yearly-bound role="group" aria-labelledby="', $field, '_label">';
		foreach ($dateParts as $part => $limit) {
			$label = $txt['tp-publication-yearly-' . $part];
			$selected = $parts[$part === 'month' ? 1 : 2] ?? '';
			echo '
						<select name="', $field, '[', $part, ']" aria-label="', $label, '" data-tp-yearly-part="', $part, '">
							<option value="">', $label, '</option>';
			for ($number = 1; $number <= $limit; $number++) {
				$option = sprintf('%02d', $number);
				$text = $part === 'month' ? ($txt['months'][$number] ?? $number) : $number;
				echo '<option value="', $option, '"', $option === $selected ? ' selected' : '', '>', $text, '</option>';
			}
			echo '</select>';
		}
		echo '
						<input type="time" name="', $field, '[time]" aria-label="', $txt['tp-publication-yearly-time'], '" value="', $parts[3] ?? '', '">';
		if ($bound === 'end') {
			echo '
						<div class="smalltext">', $txt['tp-publication-yearly-help'], '</div>';
		}
		echo '</dd>';
	}
	echo '
					</dl>
					</div>
				</div>';
}
