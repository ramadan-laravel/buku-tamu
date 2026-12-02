<!doctype html>
<html lang="id"><head><meta charset="utf-8"><title>Badge Tamu</title>
<style>
  @page { size: 90mm 60mm; margin: 0 }
  body { font-family: Arial, sans-serif; margin: 0; width: 90mm; height: 60mm; box-sizing: border-box; padding: 4mm; border: 1px solid #000; text-align: center }
  h1 { margin: 0; font-size: 14pt; background: #000; color: #fff; padding: 2mm }
  .n { font-size: 20pt; font-weight: bold; margin: 3mm 0 1mm }
  .s { font-size: 10pt; margin: 1mm 0 }
</style></head>
<body onload="window.print()">
  <h1>TAMU — {{ config('app.name') }}</h1>
  <div class="n">{{ $visit->nama }}</div>
  <div class="s">{{ $visit->instansi }}</div>
  <div class="s">Tujuan: <b>{{ $visit->staff->nama }}</b></div>
  <div class="s">{{ $visit->jam_masuk->format('d/m/Y H:i') }} · No. {{ str_pad($visit->nomor_antrean, 3, '0', STR_PAD_LEFT) }}</div>
</body></html>
