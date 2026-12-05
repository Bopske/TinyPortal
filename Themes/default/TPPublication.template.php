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
		$onceBounds[$bound] = !empty($stored['pub_' . $bound]) ? date($publicationFormat, $stored['pub_' . $bound]) : '';
		$yearlyBounds[$bound] = [];
		$value = $stored['pub_yearly_' . $bound] ?? '';
		if (is_string($value)) {
			preg_match('/\A([0-9]{2})-([0-9]{2}) ((?:[01][0-9]|2[0-3]):[0-5][0-9])\z/', $value, $yearlyBounds[$bound]);
		}

		if ($publicationMode === 'once') {
			$savedBounds[$bound] = $onceBounds[$bound] === ''
				? $txt['tp-publication-no-limit']
				: str_replace('T', ' ', $onceBounds[$bound]);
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
					<dl class="tp_title settings" data-tp-publication="once">
					<dt><label for="', $prefix, 'pub_start">', $txt['tp-publication-start'], '</label></dt>
					<dd>
						<input type="datetime-local" id="', $prefix, 'pub_start" name="', $prefix, 'pub_start" value="', $onceBounds['start'], '">
					</dd>
					<dt><label for="', $prefix, 'pub_end">', $txt['tp-publication-end'], '</label></dt>
					<dd>
						<input type="datetime-local" id="', $prefix, 'pub_end" name="', $prefix, 'pub_end" value="', $onceBounds['end'], '">
						<div class="smalltext">', $txt['tp-publication-help'], '</div>
					</dd>
					</dl>';
	if (!$allowYearly) {
		echo '<p class="smalltext">', $txt['tp-article-yearly-upgrade'], '</p></div>';
		return;
	}
	echo '
					<dl class="tp_title settings" data-tp-publication="yearly">';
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
				</div>';
}
