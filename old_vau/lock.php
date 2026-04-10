<?php
// get today's date
$today = new DateTime();
// get the season dates
$spring = new DateTime('January 1');
$summer = new DateTime('April 1');
$fall = new DateTime('July 1');
$winter = new DateTime('October 1');
// spcial dates
$start_tet = new DateTime('January 1');
$end_tet = new DateTime('January 30');

$valentine = new DateTime('February 14');

$result = 'bg.webp';
$coming = 'coming.png';
switch (true) {
	case $today >= $start_tet && $today <= $end_tet:
		$result = 'tet_bg.webp';
		$coming = 'coming_tet.png';
		break;
	case $today == $valentine;
		$result = 'valentine_bg.webp';
		break;
	case $today >= $spring && $today < $summer:
		$result = 'spring_bg.webp';
		break;
	case $today >= $summer && $today < $fall:
		$result = 'summer_bg.webp';
		break;
	case $today >= $fall && $today < $winter:
		$result = 'fall_bg.webp';
		break;
	case $today >= $winter:
		$result = 'winter_bg.webp';
		break;
} ?>

<!DOCTYPE HTML>
<html>
<head>
	<meta charset="UTF-8" />
	<title>Notification</title>
	<meta name="robots" content="noindex,nofollow" />
	<link href="assets/coming/css/style.css" rel="stylesheet" type="text/css" media="all" />
	<link href="assets/coming/css/clock.css" rel="stylesheet" type="text/css" media="all" />
	<link href='http://fonts.googleapis.com/css?family=Petit+Formal+Script' rel='stylesheet' type='text/css'>
	<link href='http://fonts.googleapis.com/css?family=Alegreya+Sans:300,400' rel='stylesheet' type='text/css'>
	<link href='http://fonts.googleapis.com/css?family=Titillium+Web:400,300' rel='stylesheet' type='text/css'>
</head>
<body style="background:url(assets/coming/images/<?= $result ?>) no-repeat;background-position:center;background-size:cover;">
	<div class="content">
		<input id="current_season" type="hidden" value="<?= $result ?>">
		<?php switch ($result) {
			case 'winter_bg.webp': ?>
				<marquee scrollamount="10" style="z-index: 99999;position: fixed;width:100%;bottom:0px;pointer-events:none;">
					<img src="assets/coming/images/noel.gif" alt="Noel">
				</marquee>
			<?php break;
			case 'tet_bg.webp': ?>
				<div style="z-index: -1;position: fixed;height:350px;top:0px;left:50%;transform:translateX(-50%);pointer-events:none;">
					<img src="assets/coming/images/tet_rung.gif" alt="Tet">
				</div>

				<div style="z-index: 99999;position: fixed;width:100%;height:330px;bottom:-30px;pointer-events:none;overflow:hidden;">
					<div class="animated_tet">
						<img style="transform: rotateY(-180deg);" src="assets/coming/images/tet.gif" alt="Tet">
					</div>

					<div class="animated_tet2">
						<img src="assets/coming/images/tet.gif" alt="Tet">
					</div>
				</div>
		<?php break;
			default:
				break;
		} ?>
		<div class="wrap">
			<div class="content-grid">
				<p><img src="assets/coming/images/top.png" title=""></p>
			</div>
			<div class="grid">
				<p style="margin-bottom: 30px;"><img src="assets/coming/images/<?= $coming ?>" title=""></p>
				<h3>We are Still Working on it.</h3>
				<div class="clock">
					<ul>
						<li id="hours"></li>
						<li id="point">:</li>
						<li id="min"></li>
						<li id="point">:</li>
						<li id="sec"></li>
					</ul>
					<div id="Date"></div>
				</div>
				<div class="clear"></div>
			</div>
			<div class="clear"></div>
			<p class="trial-btn"><a href="index" title="Trial" style="color: #fff;" rel="nofollow">Trial</a></p>
		</div>
	</div>
	<div class="clear"></div>
	<script src="assets/js/jquery.min.js"></script>
	<script src="assets/coming/js/snow.js"></script>
	<script type="text/javascript">
		$(document).ready(function() {
			// Create two variable with the names of the months and days in an array
			var monthNames = ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"];
			var dayNames = ["Sunday", "Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday"]

			// Create a newDate() object
			var newDate = new Date();
			// Extract the current date from Date object
			newDate.setDate(newDate.getDate());
			// Output the day, date, month and year    
			$('#Date').html(dayNames[newDate.getDay()] + " " + newDate.getDate() + ' ' + monthNames[newDate.getMonth()] + ' ' + newDate.getFullYear());

			setInterval(function() {
				// Create a newDate() object and extract the seconds of the current time on the visitor's
				var seconds = new Date().getSeconds();
				// Add a leading zero to seconds value
				$("#sec").html((seconds < 10 ? "0" : "") + seconds);
			}, 1000);

			setInterval(function() {
				// Create a newDate() object and extract the minutes of the current time on the visitor's
				var minutes = new Date().getMinutes();
				// Add a leading zero to the minutes value
				$("#min").html((minutes < 10 ? "0" : "") + minutes);
			}, 1000);

			setInterval(function() {
				// Create a newDate() object and extract the hours of the current time on the visitor's
				var hours = new Date().getHours();
				// Add a leading zero to the hours value
				$("#hours").html((hours < 10 ? "0" : "") + hours);
			}, 1000);
		});
	</script>
</body>
</html>