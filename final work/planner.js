// Recalculate from the current inputs so edits never accumulate rounding errors.
$(function () {
    const fields = $('input[type=number]');
    const limit = Number($('progress').attr('max'));
    function refresh() {
        let mass = 0;
        fields.each(function () {
            mass += Number(this.value) * Number(this.dataset.kg);
        });
        const remaining = limit - mass;
        $('output').text(mass + ' / ' + limit + ' kg');
        $('progress').val(Math.min(limit, mass));
        $('#status').toggleClass('warning', remaining < 0).text(
            remaining < 0 ? 'Remove at least ' + (-remaining) + ' kg' :
                remaining + ' kg available');
        $('button:first').prop('disabled', mass <= 0 || remaining < 0 || !$('form')[0].checkValidity());
    }
    fields.on('input change', refresh);
    // Native reset restores defaults after the event. Explicitly empty a retried load.
    $('form').on('reset', function (event) {
        event.preventDefault();
        fields.val(0);
        refresh();
    });
    refresh();
});
