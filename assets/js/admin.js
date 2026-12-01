(function ($) {
	'use strict';

	$(function () {
		$('.ms-color-field').wpColorPicker();

		$('.ms-range-row input[type="range"]').on('input change', function () {
			var $range = $(this);
			var $out = $range.siblings('output');
			var unit = $out.data('unit') || '';
			$out.text($range.val() + unit);
		});

		$('.ms-preset-radio').on('change', function () {
			var presetKey = $(this).val();
			var presets = (window.mosstoreAdmin && window.mosstoreAdmin.presets) ? window.mosstoreAdmin.presets : {};
			var data = presets[presetKey];

			$('.ms-preset-tile').removeClass('is-selected');
			$(this).closest('.ms-preset-tile').addClass('is-selected');

			if (!data) {
				return;
			}

			var colorKeys = ['bg_color', 'surface_color', 'accent_color', 'accent_hover', 'heading_color', 'body_color', 'muted_color'];
			colorKeys.forEach(function (key) {
				if (data[key]) {
					var $input = $('#ms-color-' + key);
					if ($input.length) {
						$input.val(data[key]).wpColorPicker('color', data[key]);
					}
				}
			});

			$('#ms-borderless').prop('checked', Boolean(data.borderless));
			$('#ms-ambient-glow').prop('checked', Boolean(data.ambient_glow));
			$('#ms-box-radius').val(data.box_radius).trigger('input');
			$('#ms-surface-opacity').val(data.surface_opacity).trigger('input');
			$('#ms-backdrop-blur').val(data.backdrop_blur).trigger('input');
		});

		$('.ms-media-pick').on('click', function (e) {
			e.preventDefault();
			var $control = $(this).closest('.ms-media-control');
			var i18n = (window.mosstoreAdmin && window.mosstoreAdmin.i18n) ? window.mosstoreAdmin.i18n : {};
			var frame = wp.media({
				title: i18n.selectImage || 'Select Banner Image',
				button: { text: i18n.useImage || 'Use This Image' },
				multiple: false,
				library: { type: 'image' }
			});

			frame.on('select', function () {
				var attachment = frame.state().get('selection').first().toJSON();
				if (!attachment || !attachment.id) {
					return;
				}
				var previewUrl = (attachment.sizes && attachment.sizes.medium) ? attachment.sizes.medium.url : attachment.url;
				$control.find('.ms-media-id').val(attachment.id);
				$control.find('.ms-media-preview').html('<img src="' + previewUrl + '" alt="">');
			});

			frame.open();
		});

		$('.ms-media-clear').on('click', function (e) {
			e.preventDefault();
			var $control = $(this).closest('.ms-media-control');
			var i18n = (window.mosstoreAdmin && window.mosstoreAdmin.i18n) ? window.mosstoreAdmin.i18n : {};
			$control.find('.ms-media-id').val('0');
			$control.find('.ms-media-preview').html('<span class="ms-media-empty">' + (i18n.noImage || 'No image selected') + '</span>');
		});
	});
})(jQuery);
