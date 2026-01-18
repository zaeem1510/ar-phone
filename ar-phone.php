<?php
/**
 * Arphone - Arabic Phonetic Algorithm (like MLphone for Malayalam)
 * Usage: php arphone.php "كتاب"
 * 
 * Licensed under GNU GPL v2
 */

class Arphone {
	private $vowels = array(
		"َ" => "A", "ً" => "A", "ُ" => "U", "ٌ" => "U", "ِ" => "I", "ٍ" => "I",
		"آ" => "A", "ا" => "A", "ى" => "Y", "ي" => "Y", "و" => "W"
	);
	
	private $consonants = array(
		"ب" => "B", "ت" => "T", "ث" => "TH", "ج" => "J", "ح" => "H", "خ" => "KH",
		"د" => "D", "ذ" => "DH", "ر" => "R", "ز" => "Z", "س" => "S", "ش" => "SH",
		"ص" => "S1", "ض" => "D1", "ط" => "T1", "ظ" => "DH1", "ع" => "3", "غ" => "GH",
		"ف" => "F", "ق" => "Q", "ك" => "K", "ل" => "L", "م" => "M", "ن" => "N", "ه" => "H",
		"ء" => "2", "أ" => "A", "إ" => "I", "ؤ" => "U"
	);
	
	private $compounds = array("ّ" => "2");
	private $modifiers = array("ْ" => "", "ّ" => "2");

	public static function compute($input) {
		$self = new self();
		$key2 = $self->_process($input);
		$key1 = preg_replace('/[AIUY]/u', '', $key2);
		$key0 = preg_replace_callback('/[1THKH|SH|DH|GH]/u', 
			function($m) { 
				$map = array('1'=>'','TH'=>'T','KH'=>'K','SH'=>'S','DH'=>'D','GH'=>'G');
				return isset($map[$m[0]]) ? $map[$m[0]] : $m[0];
			}, $key1);
		return array($key0, $key1, $key2);
	}

	private function _process($input) {
		$input = preg_replace('/[^\x{0600}-\x{06FF}]/u', '', $input);
		$input = trim($input);
		
		$input = $this->_replaceModifiedGlyphs($this->compounds, $input);
		foreach ($this->compounds as $k => $v) {
			$input = preg_replace('/' . preg_quote($k, '/') . '/u', '{' . $v . '}', $input);
		}
		
		$combined = array_merge($this->consonants, $this->vowels);
		$input = $this->_replaceModifiedGlyphs($combined, $input);
		
		foreach ($this->consonants as $k => $v) {
			$input = preg_replace('/' . preg_quote($k, '/') . '/u', '{' . $v . '}', $input);
		}
		foreach ($this->vowels as $k => $v) {
			$input = preg_replace('/' . preg_quote($k, '/') . '/u', '{' . $v . '}', $input);
		}
		
		foreach ($this->modifiers as $k => $v) {
			$input = preg_replace('/' . preg_quote($k, '/') . '/u', $v, $input);
		}
		
		$input = preg_replace('/[^0-9A-Z]/', '', $input);
		$input = preg_replace('/^A?L([TDZRSH])/u', 'L$1', $input);
		
		return $input;
	}

	private function _replaceModifiedGlyphs($glyphs, $input) {
		$glyph_pattern = implode('|', array_map('preg_quote', array_keys($glyphs)));
		$mod_pattern = implode('|', array_map('preg_quote', array_keys($this->modifiers)));
		$pattern = '/((' . $glyph_pattern . ')(' . $mod_pattern . ')?)/u';
		if (preg_match_all($pattern, $input, $matches)) {
			foreach ($matches[0] as $i => $full_match) {
				$glyph = $matches[2][$i];
				$mod = isset($matches[3][$i]) ? $matches[3][$i] : '';
				$replacement = $glyphs[$glyph] . (isset($this->modifiers[$mod]) ? $this->modifiers[$mod] : '');
				$input = str_replace($full_match, $replacement, $input);
			}
		}
		return $input;
	}
}

// CLI Test
if (isset($argv[1])) {
    $keys = Arphone::compute($argv[1]);
    echo $argv[1] . ": " . json_encode($keys) . "\n";
} else {
    echo "Usage: php arphone.php \"كتاب\"\n";
}
?>
