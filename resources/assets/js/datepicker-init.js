import Datepicker from '@themesberg/tailwind-datepicker/Datepicker';
import DateRangePicker from '@themesberg/tailwind-datepicker/DateRangePicker';

const getDatepickerOptions = (datepickerEl) => {

    const buttons = datepickerEl.hasAttribute('datepicker-buttons');
    const autohide = datepickerEl.hasAttribute('datepicker-autohide');
    const format = datepickerEl.hasAttribute('datepicker-format');
    const orientation = datepickerEl.hasAttribute('datepicker-orientation');
    const title = datepickerEl.hasAttribute('datepicker-title');
    const pickLevel = datepickerEl.hasAttribute('datepicker-pick-level');

    let options = {};
    if (buttons) {
        options.todayBtn = true;
        options.clearBtn = true;
    }
    if (autohide) {
        options.autohide = true;
    }
    if (format) {
        options.format = datepickerEl.getAttribute('datepicker-format');
    }
    if (orientation) {
        options.orientation = datepickerEl.getAttribute('datepicker-orientation');
    }
    if (title) {
        options.title = datepickerEl.getAttribute('datepicker-title');
    }
    if (pickLevel) {
        options.pickLevel = datepickerEl.getAttribute('datepicker-pick-level');
    }

    return options;
}

window.initDatepicker = () => {
    ['datepicker', 'inline-datepicker', 'date-rangepicker'].forEach( (type) => {
        document.querySelectorAll(`[${type}]`).forEach(function (datepickerEl) {
            const has_autocomplete = datepickerEl.hasAttribute('has-autocomplete');
            if(!has_autocomplete)
            {
                datepickerEl.setAttribute('autocomplete', 'off')
            }
            new Datepicker(datepickerEl, getDatepickerOptions(datepickerEl));
        });
    });
}
document.addEventListener('DOMContentLoaded', () => {
    window.initDatepicker();
});
