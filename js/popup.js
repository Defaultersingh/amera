
$(document).ready(function() {});
var myVar = setInterval(myTimer, 15000);
function myTimer() { $('#global-modal').modal('show'); clearInterval(myVar); }
