# Map data attribution

The 38 province boundaries in `indonesia-provinces.json` are adapted from
[GeoJSON Indonesia - 38 Provinsi](https://github.com/ardian28/GeoJson-Indonesia-38-Provinsi),
which identifies Badan Informasi Geospasial (BIG) as the source of its shapefile data.

The GeoJSON was adapted for this application by adding the `Propinsi` property
expected by the map and aligning the names `Daerah Istimewa Yogyakarta` and
`Kepulauan Bangka Belitung` with the names used in RUEDP records. Polygon ring
order was also reversed to match D3's spherical rendering convention.

The source repository's data is provided under the MIT License:

```text
MIT License

Copyright (c) 2024 Ardian Saputra Hasibuan

Permission is hereby granted, free of charge, to any person obtaining a copy
of this software and associated documentation files (the "Software"), to deal
in the Software without restriction, including without limitation the rights
to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
copies of the Software, and to permit persons to whom the Software is
furnished to do so, subject to the following conditions:

The above copyright notice and this permission notice shall be included in all
copies or substantial portions of the Software.

THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN THE
SOFTWARE.
```
