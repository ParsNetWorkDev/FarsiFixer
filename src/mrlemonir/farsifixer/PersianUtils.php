<?php

declare(strict_types=1);

namespace mrlemonir\farsifixer;

final class PersianUtils{

	private static array $FORMS = [
		"\u{0621}" => [0xFE80, 0xFE80],
		"\u{0622}" => [0xFE81, 0xFE82],
		"\u{0623}" => [0xFE83, 0xFE84],
		"\u{0624}" => [0xFE85, 0xFE86],
		"\u{0625}" => [0xFE87, 0xFE88],
		"\u{0626}" => [0xFE89, 0xFE8A, 0xFE8B, 0xFE8C],
		"\u{0627}" => [0xFE8D, 0xFE8E],
		"\u{0628}" => [0xFE8F, 0xFE90, 0xFE91, 0xFE92],
		"\u{0629}" => [0xFE93, 0xFE94],
		"\u{062A}" => [0xFE95, 0xFE96, 0xFE97, 0xFE98],
		"\u{062B}" => [0xFE99, 0xFE9A, 0xFE9B, 0xFE9C],
		"\u{062C}" => [0xFE9D, 0xFE9E, 0xFE9F, 0xFEA0],
		"\u{062D}" => [0xFEA1, 0xFEA2, 0xFEA3, 0xFEA4],
		"\u{062E}" => [0xFEA5, 0xFEA6, 0xFEA7, 0xFEA8],
		"\u{062F}" => [0xFEA9, 0xFEAA],
		"\u{0630}" => [0xFEAB, 0xFEAC],
		"\u{0631}" => [0xFEAD, 0xFEAE],
		"\u{0632}" => [0xFEAF, 0xFEB0],
		"\u{0633}" => [0xFEB1, 0xFEB2, 0xFEB3, 0xFEB4],
		"\u{0634}" => [0xFEB5, 0xFEB6, 0xFEB7, 0xFEB8],
		"\u{0635}" => [0xFEB9, 0xFEBA, 0xFEBB, 0xFEBC],
		"\u{0636}" => [0xFEBD, 0xFEBE, 0xFEBF, 0xFEC0],
		"\u{0637}" => [0xFEC1, 0xFEC2, 0xFEC3, 0xFEC4],
		"\u{0638}" => [0xFEC5, 0xFEC6, 0xFEC7, 0xFEC8],
		"\u{0639}" => [0xFEC9, 0xFECA, 0xFECB, 0xFECC],
		"\u{063A}" => [0xFECD, 0xFECE, 0xFECF, 0xFED0],
		"\u{0641}" => [0xFED1, 0xFED2, 0xFED3, 0xFED4],
		"\u{0642}" => [0xFED5, 0xFED6, 0xFED7, 0xFED8],
		"\u{06A9}" => [0xFB8E, 0xFB8F, 0xFB90, 0xFB91],
		"\u{0644}" => [0xFEDD, 0xFEDE, 0xFEDF, 0xFEE0],
		"\u{0645}" => [0xFEE1, 0xFEE2, 0xFEE3, 0xFEE4],
		"\u{0646}" => [0xFEE5, 0xFEE6, 0xFEE7, 0xFEE8],
		"\u{0647}" => [0xFEE9, 0xFEEA, 0xFEEB, 0xFEEC],
		"\u{0648}" => [0xFEED, 0xFEEE],
		"\u{0649}" => [0xFEEF, 0xFEF0],
		"\u{06CC}" => [0xFBFC, 0xFBFD, 0xFBFE, 0xFBFF],
		"\u{067E}" => [0xFB56, 0xFB57, 0xFB58, 0xFB59],
		"\u{0686}" => [0xFB7A, 0xFB7B, 0xFB7C, 0xFB7D],
		"\u{0698}" => [0xFB8A, 0xFB8B],
		"\u{06AF}" => [0xFB92, 0xFB93, 0xFB94, 0xFB95],
		"\u{06C0}" => [0xFBA4, 0xFBA5],
	];

	private static array $LAM_ALEF = [
		"\u{0627}" => [0xFEFB, 0xFEFC],
		"\u{0622}" => [0xFEF5, 0xFEF6],
		"\u{0623}" => [0xFEF7, 0xFEF8],
		"\u{0625}" => [0xFEF9, 0xFEFA],
	];

	private static array $NORMALIZE = [
		"\u{064A}" => "\u{06CC}",
		"\u{0643}" => "\u{06A9}",
	];

	private static array $STRIP = [
		"\u{200B}" => true,
		"\u{200C}" => true,
		"\u{200D}" => true,
		"\u{200E}" => true,
		"\u{200F}" => true,
		"\u{202A}" => true,
		"\u{202B}" => true,
		"\u{202C}" => true,
		"\u{202D}" => true,
		"\u{202E}" => true,
		"\u{2060}" => true,
		"\u{FEFF}" => true,
	];

	private static array $COMPOSE = [
		"\u{0647}\u{0654}" => "\u{06C0}",
		"\u{0627}\u{0654}" => "\u{0623}",
		"\u{0648}\u{0654}" => "\u{0624}",
	];

	private const LTR_RUN_PATTERN = '/[A-Za-z0-9\x{06F0}-\x{06F9}\x{0660}-\x{0669}]+(?:[ .,:\/@_%+\-()\x{066A}\x{066B}\x{066C}]+[A-Za-z0-9\x{06F0}-\x{06F9}\x{0660}-\x{0669}]+)*/u';

	private const PERSIAN_DETECT_PATTERN = '/[\x{0600}-\x{06FF}]/u';

	public static function fix(string $text): string{
		$lines = explode("\n", $text);
		$count = count($lines);
		for($i = 0; $i < $count; $i++){
			$line = $lines[$i];
			if($line === '' || preg_match(self::PERSIAN_DETECT_PATTERN, $line) !== 1){
				continue;
			}
			$lines[$i] = self::fixLine($line);
		}
		return implode("\n", $lines);
	}

	private static function fixLine(string $line): string{
		$composed = strtr($line, self::$COMPOSE);
		$shaped = self::shape($composed);
		$chars = self::split($shaped);
		$reversed = implode('', array_reverse($chars));
		$result = preg_replace_callback(self::LTR_RUN_PATTERN, static function(array $m): string{
			return implode('', array_reverse(self::split($m[0])));
		}, $reversed);
		return $result === null ? $reversed : $result;
	}

	private static function shape(string $line): string{
		$chars = self::split($line);
		$count = count($chars);
		$out = '';
		$i = 0;
		while($i < $count){
			$raw = $chars[$i];
			$base = self::normalize($raw);
			if($base === "\u{0644}" && $i + 1 < $count){
				$nextBase = self::normalize($chars[$i + 1]);
				if(isset(self::$LAM_ALEF[$nextBase])){
					$prevBase = $i > 0 ? self::normalize($chars[$i - 1]) : null;
					$prevConnects = $prevBase !== null && isset(self::$FORMS[$prevBase]) && count(self::$FORMS[$prevBase]) === 4;
					$pair = self::$LAM_ALEF[$nextBase];
					$code = $prevConnects ? $pair[1] : $pair[0];
					$out .= mb_chr($code, 'UTF-8');
					$i += 2;
					continue;
				}
			}
			if(!isset(self::$FORMS[$base])){
				if(!isset(self::$STRIP[$raw])){
					$out .= $raw;
				}
				$i++;
				continue;
			}
			$forms = self::$FORMS[$base];
			$isNonConnector = count($forms) === 2;
			$prevBase = $i > 0 ? self::normalize($chars[$i - 1]) : null;
			$nextBase = $i < $count - 1 ? self::normalize($chars[$i + 1]) : null;
			$prevConnects = $prevBase !== null && isset(self::$FORMS[$prevBase]) && count(self::$FORMS[$prevBase]) === 4;
			$nextIsLetter = $nextBase !== null && isset(self::$FORMS[$nextBase]);
			if($isNonConnector){
				$code = $prevConnects ? $forms[1] : $forms[0];
			}else{
				if($prevConnects && $nextIsLetter){
					$code = $forms[3];
				}elseif($prevConnects){
					$code = $forms[1];
				}elseif($nextIsLetter){
					$code = $forms[2];
				}else{
					$code = $forms[0];
				}
			}
			$out .= mb_chr($code, 'UTF-8');
			$i++;
		}
		return $out;
	}

	private static function normalize(string $char): string{
		return self::$NORMALIZE[$char] ?? $char;
	}

	private static function split(string $text): array{
		$result = mb_str_split($text, 1, 'UTF-8');
		return $result === false ? [] : $result;
	}

}
