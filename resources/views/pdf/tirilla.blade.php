<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Helvetica', 'Arial', sans-serif; font-size: 10px; color: #333; }
        .container { max-width: 700px; margin: 0 auto; padding: 15px; }
        .header { text-align: center; border-bottom: 2px solid #0E55B9; padding-bottom: 8px; margin-bottom: 10px; }
        .header h1 { font-size: 14px; color: #0E55B9; }
        .header p { font-size: 9px; color: #666; }
        .info-grid { display: table; width: 100%; margin-bottom: 10px; }
        .info-row { display: table-row; }
        .info-cell { display: table-cell; padding: 2px 5px; }
        .info-label { font-size: 8px; color: #888; text-transform: uppercase; }
        .info-value { font-size: 10px; font-weight: bold; }
        table.detail { width: 100%; border-collapse: collapse; margin-bottom: 8px; }
        table.detail th { background: #F3F4F6; color: #555; font-size: 8px; text-transform: uppercase; padding: 4px 6px; text-align: left; border-bottom: 1px solid #ddd; }
        table.detail td { padding: 3px 6px; font-size: 9px; border-bottom: 1px solid #eee; }
        table.detail td.money { text-align: right; font-family: 'Courier New', monospace; }
        .section-title { font-size: 10px; font-weight: bold; color: #0E55B9; margin: 8px 0 4px; border-bottom: 1px solid #E5E7EB; padding-bottom: 2px; }
        .totals { background: #F9FAFB; border: 1px solid #E5E7EB; border-radius: 4px; padding: 8px; margin-top: 10px; }
        .totals table { width: 100%; }
        .totals td { padding: 2px 6px; font-size: 10px; }
        .totals .neto { font-size: 14px; font-weight: bold; color: #0E55B9; }
        .footer { text-align: center; margin-top: 15px; font-size: 8px; color: #999; border-top: 1px solid #eee; padding-top: 5px; }
    </style>
</head>
<body>
<div class="container">
    {{-- Encabezado --}}
    <div class="header">
        <h1>{{ $empresa->nombre }}</h1>
        <p>NIT: {{ $empresa->nit ?? '-' }} | {{ $empresa->razon_social ?? '' }}</p>
        <p style="margin-top:4px; font-size:11px; font-weight:bold;">COMPROBANTE DE PAGO</p>
    </div>

    {{-- Datos del trabajador --}}
    <table style="width:100%; margin-bottom:10px;">
        <tr>
            <td style="width:50%">
                <span class="info-label">Trabajador</span><br>
                <span class="info-value">{{ $asociado->apellidos }} {{ $asociado->nombres }}</span>
            </td>
            <td style="width:25%">
                <span class="info-label">Documento</span><br>
                <span class="info-value">{{ $asociado->documento }}</span>
            </td>
            <td style="width:25%">
                <span class="info-label">Cargo</span><br>
                <span class="info-value">{{ $contrato->servicioCargo?->cargoAsociado?->nombre ?? '-' }}</span>
            </td>
        </tr>
        <tr>
            <td>
                <span class="info-label">Periodo</span><br>
                <span class="info-value">{{ $sabana->fecha_inicio?->format('d/m/Y') }} - {{ $sabana->fecha_final?->format('d/m/Y') }}</span>
            </td>
            <td>
                <span class="info-label">Sueldo Base</span><br>
                <span class="info-value">${{ number_format($sabana->sueldo_base, 0, ',', '.') }}</span>
            </td>
            <td>
                <span class="info-label">Dias Trabajados</span><br>
                <span class="info-value">{{ $sabana->dias_trabajados }}</span>
            </td>
        </tr>
    </table>

    {{-- Tabla lado a lado: Ingresos | Deducciones --}}
    <table style="width:100%">
        <tr>
            <td style="width:50%; vertical-align:top; padding-right:5px;">
                <p class="section-title">INGRESOS</p>
                <table class="detail">
                    <tr><th>Concepto</th><th style="text-align:right">Valor</th></tr>
                    <tr><td>Sueldo</td><td class="money">${{ number_format($sabana->sueldo_base, 0, ',', '.') }}</td></tr>
                    @if($sabana->compensacion_basica > 0)
                    <tr><td>Compensacion</td><td class="money">${{ number_format($sabana->compensacion_basica, 0, ',', '.') }}</td></tr>
                    @endif
                    @if($sabana->auxilio_transporte > 0)
                    <tr><td>Aux. Transporte</td><td class="money">${{ number_format($sabana->auxilio_transporte, 0, ',', '.') }}</td></tr>
                    @endif
                    @if($sabana->precio_hora_extra_diurna > 0)
                    <tr><td>H.E. Diurna ({{ $sabana->total_hora_extra_diurna }}h)</td><td class="money">${{ number_format($sabana->precio_hora_extra_diurna, 0, ',', '.') }}</td></tr>
                    @endif
                    @if($sabana->precio_hora_extra_nocturna > 0)
                    <tr><td>H.E. Nocturna ({{ $sabana->total_hora_extra_nocturna }}h)</td><td class="money">${{ number_format($sabana->precio_hora_extra_nocturna, 0, ',', '.') }}</td></tr>
                    @endif
                    @if($sabana->precio_hora_recargo_nocturno > 0)
                    <tr><td>Rec. Nocturno ({{ $sabana->total_hora_recargo_nocturno }}h)</td><td class="money">${{ number_format($sabana->precio_hora_recargo_nocturno, 0, ',', '.') }}</td></tr>
                    @endif
                    @if($sabana->otros_ingresos_salariales > 0)
                    <tr><td>Otros Ing. Salariales</td><td class="money">${{ number_format($sabana->otros_ingresos_salariales, 0, ',', '.') }}</td></tr>
                    @endif
                    @if($sabana->otros_ingresos_no_salariales > 0)
                    <tr><td>Otros Ing. No Sal.</td><td class="money">${{ number_format($sabana->otros_ingresos_no_salariales, 0, ',', '.') }}</td></tr>
                    @endif
                    @foreach($otrosIngresos as $oi)
                    <tr><td>{{ $oi->tipoIngreso?->nombre ?? $oi->descripcion ?? 'Otro' }}</td><td class="money">${{ number_format($oi->valor, 0, ',', '.') }}</td></tr>
                    @endforeach
                    <tr style="border-top:2px solid #0E55B9"><td><strong>TOTAL INGRESOS</strong></td><td class="money" style="color:#0E55B9"><strong>${{ number_format($sabana->total_ingresos, 0, ',', '.') }}</strong></td></tr>
                </table>
            </td>
            <td style="width:50%; vertical-align:top; padding-left:5px;">
                <p class="section-title">DEDUCCIONES</p>
                <table class="detail">
                    <tr><th>Concepto</th><th style="text-align:right">Valor</th></tr>
                    @if($sabana->salud_empleado > 0)
                    <tr><td>Salud</td><td class="money">${{ number_format($sabana->salud_empleado, 0, ',', '.') }}</td></tr>
                    @endif
                    @if($sabana->pension_empleado > 0)
                    <tr><td>Pension</td><td class="money">${{ number_format($sabana->pension_empleado, 0, ',', '.') }}</td></tr>
                    @endif
                    @if($sabana->fsp_solidaridad + $sabana->fsp_subsistencia > 0)
                    <tr><td>Fondo Solidaridad</td><td class="money">${{ number_format($sabana->fsp_solidaridad + $sabana->fsp_subsistencia, 0, ',', '.') }}</td></tr>
                    @endif
                    @if($sabana->rete_fuente > 0)
                    <tr><td>Retencion Fuente</td><td class="money">${{ number_format($sabana->rete_fuente, 0, ',', '.') }}</td></tr>
                    @endif
                    @if($sabana->deduccion_inasistencia > 0)
                    <tr><td>Ded. Inasistencia</td><td class="money">${{ number_format($sabana->deduccion_inasistencia, 0, ',', '.') }}</td></tr>
                    @endif
                    @if($sabana->otras_deducciones > 0)
                    <tr><td>Otras Deducciones</td><td class="money">${{ number_format($sabana->otras_deducciones, 0, ',', '.') }}</td></tr>
                    @endif
                    @foreach($otrosEgresos as $oe)
                    <tr><td>{{ $oe->tipoEgreso?->nombre ?? $oe->descripcion ?? 'Otro' }}</td><td class="money">${{ number_format($oe->valor, 0, ',', '.') }}</td></tr>
                    @endforeach
                    <tr style="border-top:2px solid #dc2626"><td><strong>TOTAL DEDUCCIONES</strong></td><td class="money" style="color:#dc2626"><strong>${{ number_format($sabana->total_deducciones, 0, ',', '.') }}</strong></td></tr>
                </table>
            </td>
        </tr>
    </table>

    {{-- Neto --}}
    <div class="totals">
        <table>
            <tr>
                <td style="width:60%">
                    <span class="info-label">EPS: {{ $asociado->eps?->nombre ?? '-' }}</span> |
                    <span class="info-label">AFP: {{ $asociado->afp?->nombre ?? '-' }}</span> |
                    <span class="info-label">Banco: {{ $asociado->banco?->nombre ?? '-' }} {{ $asociado->cuenta_bancaria }}</span>
                </td>
                <td style="text-align:right">
                    <span style="font-size:9px; color:#666;">NETO A PAGAR</span><br>
                    <span class="neto">${{ number_format($sabana->total_neto, 0, ',', '.') }}</span>
                </td>
            </tr>
        </table>
    </div>

    <div class="footer">
        Generado el {{ now()->format('d/m/Y H:i') }} | Este documento es un comprobante de pago informativo
    </div>
</div>
</body>
</html>
