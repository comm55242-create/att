<?php
function letter10($text){
	if(strlen($text) > 10){
		$textt =  $text;
	}else{
		$textt = $text.str_repeat(' ', (10 - strlen($text)));
	}
	return $textt;
}
function letter30($text){
	if(strlen($text) > 30){
		$textt =  $text;
	}else{
		$textt = $text.str_repeat(' ', (30 - strlen($text)));
	}
	return $textt;
}

function gettime(int $totalMinutes){
	$numberOfHours = floor($totalMinutes/60);
	$numberOfMinutes = $totalMinutes%60;
	return $numberOfHours.'h '.$numberOfMinutes.' mins';
}

?>