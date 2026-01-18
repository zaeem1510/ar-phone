# Arphone

[![License: GPL v2](https://img.shields.io/badge/License-GPL%20v2-blue.svg)](https://www.gnu.org/licenses/gpl-2.0)

**Arphone** is a phonetic algorithm for indexing Arabic words by their pronunciation, like [Metaphone](https://en.wikipedia.org/wiki/Metaphone) for English or [MLphone](https://github.com/knadh/mlphone) for Malayalam.

The algorithm generates **three Romanized phonetic keys** of varying phonetic proximity for a given Arabic word:

- **key0**: Broad hash (no emphatic distinctions)
- **key1**: Includes emphatic sounds (صضطظ → S1,D1,T1,DH1)
- **key2**: Full detail with vowels, gemination, sun letters

## Examples

| Arabic | key0 | key1 | key2 | Pronunciation |
|--------|------|------|------|---------------|
| كتاب | KTB | KTB | KTAB | Kitaab |
| السلام | LSLM | LSLM | ALSALAM | As-salaam |
| صديق | SDQ | S1DQ | SADIQ | Sadiiq |
| الشمس | LSHMS | LSHMS | ALSHAMS | Ash-shams |
| محمد | MHMD | MHMD | MUHAMMAD | Muhammad |

## Usage

### Python
```python
from arphone import Arphone
converter = Arphone()
keys = converter.compute("كتاب")  # ['KTB', 'KTB', 'KTAB']
