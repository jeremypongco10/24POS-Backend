/**********************************/
/*
/* jquery fancy textbox plugin
/* author: Muhammad Shahbaz Saleem
/* url: http://www.egrappler.com
/* licnese: http://www.egrappler.com/license
/*
/**********************************/

(function ($) {
    $.fn.extend({
        ftext: function () {
            return this.each(function () {
                var cls = 'fancy-textbox';
                var textbox = $(this);

                var id = textbox.attr('id');
                if (id == null || id == undefined || id == '') {
                    id = cls + '-' + $('.' + cls).size() + 1;
                    textbox.attr('id', id);
                }

                var label = textbox.attr('data-label');
                var animation = textbox.attr('data-animation');
                var mask = textbox.attr('data-mask');
                var icon = textbox.attr('data-icon');

                if (label == undefined) label = '';
                if (mask == undefined) mask = '';
                if (icon == undefined) icon = '';

                var labelControl = null;
                if (label != '' && icon == '')
                    labelControl = $('<label class="label" for="' + id + '">' + label + '</label>');
                else if (label != '' && icon != '')
                    labelControl = $('<label class="label icon text" no-repeat left center;" for="' + id + '"><i class="' + icon + '"></i>' + label + '</label>');
                else if (label == '' && icon != '')
                    labelControl = $('<label class="label icon" for="' + id + '"><i class="' + icon + '"></i></label>');

                //add a wrapper around the text box and place the textbox within that wrapper, this will help positioning and animating the label

                var wrapper = $('<div class="' + cls + '-wrapper"></div>');
                textbox.before(wrapper);
                textbox.addClass(cls).addClass('masked');


                if (animation == 'box-3d' || animation == 'box-3d-in' || animation == 'box-3d-up' || animation == 'box-3d-out') {
                    wrapper.append('<div class="wrap-3d"><div class="face front"> </div> <div class="face back">  </div> </div>');
                    textbox.appendTo(wrapper.find('.back'));
                    labelControl.appendTo(wrapper.find('.front'));
                }
                else {
                    textbox.appendTo(wrapper);
                    textbox.after(labelControl);
                }

                //add animation class to wrapper, label will be styled and positioned based on this animation class
                //fancy-textbox.css contains all the styles for available animation classes, you can modify the css
                //file to suit your requirements.

                wrapper.addClass(animation);

                var labelWidth = parseFloat(textbox.parent().find('label').outerWidth());
                textbox.css('text-indent', labelWidth + 'px');

                if (animation == 'balloon') {
                    var arrow = $('<label class="arrow"></label>');
                    labelControl.after(arrow);
                    arrow.css('left', labelWidth / 2 + 'px');
                }

                textbox.val(mask);

                wrapper.find('input').focus(function () {

                    if ($(this).parent().hasClass('slide')) {
                        var indent = $(this).css('text-indent');
                        $(this).data('text-indent', indent);
                        $(this).css('text-indent', 0).removeClass('masked');
                        $(this).parent().find('label').css({ 'transform': 'translateX(-100%)', '-webkit-transform': 'translateX(-100%)', '-moz-transform': 'translateX(-100%)' });
                    }
                                   
                    
                    //handle input mask
                    if ($(this).val() == $(this).attr('data-mask')) {
                        $(this).val('');
                    }
                });

                wrapper.find('input').blur(function () {
                    if ($(this).parent().hasClass('slide')) {
                        $(this).css('text-indent', $(this).data('text-indent')).addClass('masked');
                        $(this).parent().find('label').css({ 'transform': 'translateX(0)', '-webkit-transform': 'translateX(0)', '-moz-transform': 'translateX(0)' });
                    
                    }

                    //handle input mask
                    if ($(this).val() == '') {
                        $(this).val($(this).attr('data-mask'));
                    }
                });
            });
        }
    });
})(jQuery);

