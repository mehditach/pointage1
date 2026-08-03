var myarr;

myarr = [
  {
    id: 0,
    startValue: 1,
    endValue: 10,
    color: "#F6B02e",
    startAt: "2015-03-22 00:00",
    endAt: "2015-03-22 23:59",
  }, {
    id: 1,
    startValue: 12,
    endValue: 20,
    color: "#3b9b3c",
    startAt: "2015-03-22 00:00",
    endAt: "2015-03-22 23:59"
  }
  , {
    id: 2,
    startValue: 21,
    color:'#2645a4',
    endValue: 24,
    startAt: "2015-03-22 00:00",
    endAt: "2015-03-22 23:59"
  }
];

$(function() {
  var renderLabel;
  renderLabel = function(ui, customContent) {
    var content, endAt, range, startAt;
    if (customContent == null) {
      customContent = false;
    }
    range = ui.range;
    console.log(range.startValue);
    $('#Heursup'+range.id+'HeureDebut').val(range.startValue);
    $('#Heursup'+range.id+'HeureFin').val(range.endValue);
    // startAt = moment(range.startAt, "YYYY-MM-DD h:mm").add(range.startValue, "minutes");
    // endAt = moment(range.startAt, "YYYY-MM-DD h:mm").add(range.endValue, "minutes");
    // content = "" + (startAt.format("YYYY-MM-DD h:mm")) + " -- " + (endAt.format("YYYY-MM-DD h:mm"));
    // if (customContent) {
    //   content = $("<div style='left: -40px;position: absolute;'>" + (startAt.format("YYYY-MM-DD h:mm")) + "</div><div style='right: -40px;position: absolute;'>" + (endAt.format("YYYY-MM-DD h:mm")) + "</div>");
    // }
    // return content;
  };
  $('#slider-range').rangeSlider({
    min: 0,
    max: 24,
    ranges: myarr,
    rangeSlide: function(event, ui) {
      return $("#display-chiffre").empty().append(renderLabel(ui));

    }
  });
  $('#slider-range-timer').rangeSlider({
    min: 0,
    max: 24,
    ranges: myarr,
    rangeSlide: function(event, ui) {
      return $("#display-timer").empty().append(renderLabel(ui));
    }
  });
  return $('#slider-range-custom-label').rangeSlider({
    min: 0,
    max: 24,
    ranges: myarr,
    rangeLabel: function(event, ui) {
      return ui.label.empty().append(renderLabel(ui, true));
    },
    rangeSlide: function(event, ui) {
      return $("#display-label-timer").empty().append(renderLabel(ui));
    }
  });
});
