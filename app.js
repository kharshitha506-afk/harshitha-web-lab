$(function () {
  const form = $('form');
  const receipt = $('#receipt');
  const error = $('[role=alert]');
  form.on('submit', function (event) {
    event.preventDefault();
    error.empty();
    const button = form.find('button').prop('disabled', true).text('Submitting…');
    $.post(this.action, form.serialize(), null, 'json')
      .done(function (data) {
        const list = receipt.find('dl').empty();
        $.each(data, function (label, value) {
          $('<div>').append($('<dt>').text(label), $('<dd>').text(value)).appendTo(list);
        });
        form.prop('hidden', true);
        receipt.prop('hidden', false).trigger('focus');
      })
      .fail(function (xhr) {
        error.text(xhr.responseJSON?.error || 'Submission failed. Check your connection and try again.');
      })
      .always(function () {
        button.prop('disabled', false).text('Submit registration →');
      });
  });
  $('.edit').on('click', function () {
    receipt.prop('hidden', true);
    form.prop('hidden', false).find('input:first').trigger('focus');
  });
});
