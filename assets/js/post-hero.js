/**
 * FetchPriority Featured Image — per-post hero image picker (meta box).
 */
(function ($) {
	'use strict';

	var cfg = window.FPFI_POST_HERO || {};
	var frame;

	$(document).on('click', '.fpfi-hero-choose', function (e) {
		e.preventDefault();
		var box = $(this).closest('.fpfi-hero-picker');

		if (!window.wp || !wp.media) {
			return;
		}
		frame = wp.media({
			title: cfg.title,
			button: { text: cfg.button },
			library: { type: 'image' },
			multiple: false
		});
		frame.on('select', function () {
			var att = frame.state().get('selection').first().toJSON();
			var size = att.sizes && att.sizes.medium ? att.sizes.medium : att;
			box.find('.fpfi-hero-id').val(att.id);
			box.find('.fpfi-hero-preview').empty().append(
				$('<img>', { src: size.url, alt: '' }).css({ maxWidth: '100%', height: 'auto' })
			);
			box.find('.fpfi-hero-remove').show();
		});
		frame.open();
	});

	$(document).on('click', '.fpfi-hero-remove', function (e) {
		e.preventDefault();
		var box = $(this).closest('.fpfi-hero-picker');
		box.find('.fpfi-hero-id').val('');
		box.find('.fpfi-hero-preview').empty();
		$(this).hide();
	});
}(jQuery));
