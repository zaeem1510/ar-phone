#! /usr/bin/env python3
# -*- coding: utf-8 -*-
'''
	Arphone - Arabic Phonetic Algorithm
	https://github.com/[YOUR_USERNAME]/arphone
	
	Licensed under GNU GPL v2 (like MLphone)
	key0: Broad phonetic hash
	key1: Emphatic distinctions  
	key2: Full detail with vowels/modifiers
'''

import re

class Arphone:
	def __init__(self):
		self.__vowels = {
			"َ": "A", "ً": "A", "ُ": "U", "ٌ": "U", "ِ": "I", "ٍ": "I",
			"آ": "A", "ا": "A", "ى": "Y", "ي": "Y", "و": "W"
		}
		self.__consonants = {
			"ب": "B", "ت": "T", "ث": "TH", "ج": "J", "ح": "H", "خ": "KH",
			"د": "D", "ذ": "DH", "ر": "R", "ز": "Z", "س": "S", "ش": "SH",
			"ص": "S1", "ض": "D1", "ط": "T1", "ظ": "DH1", "ع": "3", "غ": "GH",
			"ف": "F", "ق": "Q", "ك": "K", "ل": "L", "م": "M", "ن": "N", "ه": "H",
			"ء": "2", "أ": "A", "إ": "I", "ؤ": "U"
		}
		self.__compounds = {"ّ": "2"}
		self.__modifiers = {"ْ": "", "ّ": "2"}

	def compute(self, input_str):
		key2 = self._process(input_str)
		key1 = re.sub(r'[AIUY]', '', key2)
		key0 = re.sub(r'[1THKH SH DH GH]', 
			lambda m: {'1':'','TH':'T','KH':'K','SH':'S','DH':'D','GH':'G'}.get(m.group(), m.group()), 
			key1)
		return [key0, key1, key2]

	def _process(self, input_str):
		input_str = re.sub(r'[^\u0600-\u06FF]', '', input_str).strip()
		input_str = self._replaceModifiedGlyphs(self.__compounds, input_str)
		
		for k, v in self.__compounds.items():
			input_str = re.sub(re.escape(k), '{' + v + '}', input_str)
		
		combined = dict(list(self.__consonants.items()) + list(self.__vowels.items()))
		input_str = self._replaceModifiedGlyphs(combined, input_str)
		
		for k, v in self.__consonants.items():
			input_str = re.sub(re.escape(k), '{' + v + '}', input_str)
		for k, v in self.__vowels.items():
			input_str = re.sub(re.escape(k), '{' + v + '}', input_str)
		
		for k, v in self.__modifiers.items():
			input_str = re.sub(re.escape(k), v, input_str)
		
		input_str = re.sub(r'[^0-9A-Z]', '', input_str)
		input_str = re.sub(r'^A?L([TDZRSH])', r'L\1', input_str)
		return input_str

	def _replaceModifiedGlyphs(self, glyphs, input_str):
		glyph_pattern = '|'.join([re.escape(k) for k in glyphs.keys()])
		mod_pattern = '|'.join([re.escape(k) for k in self.__modifiers.keys()])
		exp = re.compile('((' + glyph_pattern + ')(' + mod_pattern + ')?)')
		matches = exp.findall(input_str)
		if matches:
			for match in matches:
				full_match = match[0]
				glyph = match[1]
				mod = match[2] if len(match) > 2 and match[2] else ''
				replacement = glyphs[glyph] + (self.__modifiers.get(mod, '') if mod else '')
				input_str = input_str.replace(full_match, replacement)
		return input_str

if __name__ == "__main__":
	converter = Arphone()
	print("Arphone Test Results:")
	for word in ["كتاب", "السلام", "صديق", "الشمس", "محمد"]:
		print(f"{word}: {converter.compute(word)}")
