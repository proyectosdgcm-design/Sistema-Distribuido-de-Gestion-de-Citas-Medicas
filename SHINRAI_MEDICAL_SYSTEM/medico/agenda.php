<?php
include '../includes/layout_header.php'; // Esto abre el HTML, carga estilos y el Header
include '../includes/layout_header.php';
    //$fechahoy=date('Y-m-d');
    $select=isset($_GET['seleccion']) ? $_GET['seleccion'] : $fechahoy;
    $fechahoy='2025-11-10';
    $sql="SELECT COUNT(*) AS programas
    FROM  citas C
    INNER JOIN perfil_paciente P ON P.id=C.paciente_id
    WHERE C.medico_id=? AND C.fecha=?
    ORDER BY C.hora ASC";
    $stmt=$conn->prepare($sql);
    $stmt->bind_param("is", $user_id, $select); 
    $stmt->execute();
    $result = $stmt->get_result();
    $fila = $result->fetch_assoc();
    $programas_actuales=$fila['programas'];
?>
<link rel="stylesheet" href="style-medico.css">
<div class="top-agenda">
    <div class="datos-personales">
        <div class="datos">
            <div class="icono">
                <svg width="48" height="48" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M0 10C0 4.47715 4.47715 0 10 0H38C43.5229 0 48 4.47715 48 10V38C48 43.5229 43.5228 48 38 48H10C4.47715 48 0 43.5228 0 38V10Z" fill="white" fill-opacity="0.2"/>
                    <path d="M31 33V31C31 29.9391 30.5786 28.9217 29.8284 28.1716C29.0783 27.4214 28.0609 27 27 27H21C19.9391 27 18.9217 27.4214 18.1716 28.1716C17.4214 28.9217 17 29.9391 17 31V33" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M24 23C26.2091 23 28 21.2091 28 19C28 16.7909 26.2091 15 24 15C21.7909 15 20 16.7909 20 19C20 21.2091 21.7909 23 24 23Z" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            <div class="dato">
                <p class="tipo-estatico">Medico</p>   
                <p class="tipo-recuperado">Dr. <?=$nombres?></p>
                <p class="tipo-recuperado"><?=$apellidos?></p>
            </div>
        </div>
        <div class="datos">
            <div class="icono">
                <svg width="48" height="48" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M0 10C0 4.47715 4.47715 0 10 0H38C43.5229 0 48 4.47715 48 10V38C48 43.5229 43.5228 48 38 48H10C4.47715 48 0 43.5228 0 38V10Z" fill="white" fill-opacity="0.2"/>
                    <path d="M20 14V18" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M28 14V18" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M31 16H17C15.8954 16 15 16.8954 15 18V32C15 33.1046 15.8954 34 17 34H31C32.1046 34 33 33.1046 33 32V18C33 16.8954 32.1046 16 31 16Z" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M15 22H33" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            <div class="dato">
                <p class="tipo-estatico">Especialidad</p>
                <p class="tipo-recuperado"><?=$especialidad?></p>
            </div>
        </div>
        <div class="datos">
            <div class="icono">
                <svg width="48" height="48" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M0 10C0 4.47715 4.47715 0 10 0H38C43.5229 0 48 4.47715 48 10V38C48 43.5229 43.5228 48 38 48H10C4.47715 48 0 43.5228 0 38V10Z" fill="white" fill-opacity="0.2"/>
                    <path d="M32 22C32 26.993 26.461 32.193 24.601 33.799C24.4277 33.9293 24.2168 33.9998 24 33.9998C23.7832 33.9998 23.5723 33.9293 23.399 33.799C21.539 32.193 16 26.993 16 22C16 19.8783 16.8429 17.8434 18.3431 16.3431C19.8434 14.8429 21.8783 14 24 14C26.1217 14 28.1566 14.8429 29.6569 16.3431C31.1571 17.8434 32 19.8783 32 22Z" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M24 25C25.6569 25 27 23.6569 27 22C27 20.3431 25.6569 19 24 19C22.3431 19 21 20.3431 21 22C21 23.6569 22.3431 25 24 25Z" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            <div class="dato">
                <p class="tipo-estatico">Sede Actual</p>
                <p class="tipo-recuperado"><?=$sede?></p>
            </div>
        </div>
        <div class="datos">
            <div class="icono">
                <svg width="48" height="48" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M0 10C0 4.47715 4.47715 0 10 0H38C43.5229 0 48 4.47715 48 10V38C48 43.5229 43.5228 48 38 48H10C4.47715 48 0 43.5228 0 38V10Z" fill="white" fill-opacity="0.2"/>
                    <path d="M24 18V24L28 26" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M24 34C29.5228 34 34 29.5228 34 24C34 18.4772 29.5228 14 24 14C18.4772 14 14 18.4772 14 24C14 29.5228 18.4772 34 24 34Z" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            <div class="dato">
                <p class="tipo-estatico">Citas del Día</p>
                <p class="tipo-recuperado"><?=$programas_actuales?> Programadas</p>
            </div>
        </div>
    </div>
</div>
<div class="datos-calendario">
    <div class="calendario">
        <div class="top-calendario">
            <div class="caja-top-calendario">
                <svg width="36" height="36" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M0 10C0 4.47715 4.47715 0 10 0H26C31.5228 0 36 4.47715 36 10V26C36 31.5228 31.5228 36 26 36H10C4.47715 36 0 31.5228 0 26V10Z" fill="#267373" fill-opacity="0.1"/>
                    <path d="M14.667 9.66666V13" stroke="#267373" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M21.333 9.66666V13" stroke="#267373" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M23.8333 11.3333H12.1667C11.2462 11.3333 10.5 12.0795 10.5 13V24.6667C10.5 25.5872 11.2462 26.3333 12.1667 26.3333H23.8333C24.7538 26.3333 25.5 25.5872 25.5 24.6667V13C25.5 12.0795 24.7538 11.3333 23.8333 11.3333Z" stroke="#267373" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M10.5 16.3333H25.5" stroke="#267373" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <p>Calendario</p>
            </div>
        </div>
        <hr class="separacion">
        <div class="porta-agenda">
            <?php
                $anio=isset($_GET['anio']) ? (int)$_GET['anio'] : 2025;
                $mes=isset($_GET['mes']) ? (int)$_GET['mes'] : 11;
                $select=isset($_GET['seleccion']) ? $_GET['seleccion'] : $fechahoy;

                $meses=[
                    1=>'Enero',2=>'Febrero',3=>'Marzo',4=>'Abril',5=>'Mayo',6=>'Junio',
                    7=>'Julio',8=>'Agosto',9=>'Septiembre',10=>'Octubre',11=>'Noviembre',12=>'Diciembre'
                ];

                $dias=['Dom','Lun','Mar','Mié','Jue','Vie','Sáb'];

                $fecha_inicio=DateTime::createFromFormat('Y-n-j', "$anio-$mes-1");
                if(!$fecha_inicio){
                    $fecha_inicio=new DateTime('first day of this month');
                }

                $anio=(int)$fecha_inicio->format('Y');
                $mes=(int)$fecha_inicio->format('n');

                $primer_diaMes=(clone $fecha_inicio)->modify('first day of this month');
                $ultimo_diaMes=(clone $fecha_inicio)->modify('last day of this month');

                $inicio_presM=(clone $primer_diaMes)->modify('-'.$primer_diaMes->format('w').' days');
                $fin_presM=(clone $ultimo_diaMes)->modify('+'.(6-$ultimo_diaMes->format('w')).' days');

                $semanas=[];
                $cursor=clone $inicio_presM;
                while($cursor<=$fin_presM){
                    $semana=[];
                    for($i=0;$i<7;$i++){
                        $semana[]=clone $cursor;
                        $cursor->modify('+1 day');
                    }
                    $semanas[]=$semana;
                }

                $mes_anterior=(clone $fecha_inicio)->modify('-1 month');
                $mes_despues=(clone $fecha_inicio)->modify('+1 month');
            ?>
            <div class="agenda-principal"> 
                <div class="agenda-header">
                    <div class="agenda-nav">
                        <div>
                            <a href="?anio=<?= $mes_anterior->format('Y') ?>&mes=<?= $mes_anterior->format('n')?> &seleccion=<?= urlencode($select)?>">
                                <svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <g opacity="0.5">
                                    <mask id="path-1-inside-1_1_1100" fill="white">
                                        <path d="M0 8C0 3.58172 3.58172 0 8 0H20C24.4183 0 28 3.58172 28 8V20C28 24.4183 24.4183 28 20 28H8C3.58172 28 0 24.4183 0 20V8Z"/>
                                    </mask>
                                    <path d="M8 0V1H20V0V-1H8V0ZM28 8H27V20H28H29V8H28ZM20 28V27H8V28V29H20V28ZM0 20H1V8H0H-1V20H0ZM8 28V27C4.13401 27 1 23.866 1 20H0H-1C-1 24.9706 3.02944 29 8 29V28ZM28 20H27C27 23.866 23.866 27 20 27V28V29C24.9706 29 29 24.9706 29 20H28ZM20 0V1C23.866 1 27 4.13401 27 8H28H29C29 3.02944 24.9706 -1 20 -1V0ZM8 0V-1C3.02944 -1 -1 3.02944 -1 8H0H1C1 4.13401 4.13401 1 8 1V0Z" fill="black" fill-opacity="0.1" mask="url(#path-1-inside-1_1_1100)"/>
                                    <path d="M16 18L12 14L16 10" stroke="#0A0A0A" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round"/>
                                    </g>
                                </svg>
                            </a>
                        </div>
                        <div class="agenda-titulo">
                            <?= htmlspecialchars($meses[$mes]). ' ' . $anio?>
                        </div>
                        <div>
                            <a href="?anio=<?= $mes_despues->format('Y') ?>&mes=<?= $mes_despues->format('n')?> &seleccion=<?= urlencode($select)?>">
                                <svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <g opacity="0.5">
                                    <mask id="path-1-inside-1_1_1103" fill="white">
                                        <path d="M0 8C0 3.58172 3.58172 0 8 0H20C24.4183 0 28 3.58172 28 8V20C28 24.4183 24.4183 28 20 28H8C3.58172 28 0 24.4183 0 20V8Z"/>
                                    </mask>
                                    <path d="M8 0V1H20V0V-1H8V0ZM28 8H27V20H28H29V8H28ZM20 28V27H8V28V29H20V28ZM0 20H1V8H0H-1V20H0ZM8 28V27C4.13401 27 1 23.866 1 20H0H-1C-1 24.9706 3.02944 29 8 29V28ZM28 20H27C27 23.866 23.866 27 20 27V28V29C24.9706 29 29 24.9706 29 20H28ZM20 0V1C23.866 1 27 4.13401 27 8H28H29C29 3.02944 24.9706 -1 20 -1V0ZM8 0V-1C3.02944 -1 -1 3.02944 -1 8H0H1C1 4.13401 4.13401 1 8 1V0Z" fill="black" fill-opacity="0.1" mask="url(#path-1-inside-1_1_1103)"/>
                                    <path d="M12 18L16 14L12 10" stroke="#0A0A0A" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round"/>
                                </g>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
                <div style="height: 75%;">
                    <table class="calendario-grid">
                        <thead>
                            <tr>
                                <?php foreach ($dias as $d): ?>
                                    <td class="dias-titulos"><?= htmlspecialchars($d)?></td>
                                <?php endforeach;?>
                            </tr>
                        </thead>
                        <tbody style="font-size: 14px;">
                            <?php
                                $hoyStr=(new DateTime('today'))->format('Y-m-d');
                                $selectedStr='';
                                // Normaliza la fecha seleccionada si viene vacía o inválida
                                $obj_select=DateTime::createFromFormat('Y-m-d', $select);
                                if ($obj_select) $selectedStr=$obj_select->format('Y-m-d');

                                foreach ($semanas as $semana):
                                    echo '<tr>';
                                    foreach ($semana as $fecha):
                                        $Ames=((int)$fecha->format('n') === $mes);
                                        $Ahoy=($fecha->format('Y-m-d') === $hoyStr);
                                        $el_select = ($selectedStr && $fecha->format('Y-m-d') === $selectedStr);

                                        $clases=[];
                                        if (!$Ames) $clases[]='mes-adjuntos';
                                        if ($Ahoy) $clases[]='estilo-hoy';
                                        if ($el_select) $clases[] ='estilo-seleccionado';

                                        $fechaStr = $fecha->format('Y-m-d');
                                        echo '<td class="'.implode(' ', $clases).'">';
                                        echo '<span class="dia">';
                                        echo '<a href="?anio='.$anio.'&mes='.$mes.'&seleccion='.$fechaStr.'">'.$fecha->format('j').'</a>';
                                        echo '</span>';
                                        echo '</td>';
                                    endforeach;
                                    echo '</tr>';
                                endforeach;
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="calendario-citas">
        <div class="header-calendario-citas">
            <div class="caja-datos-dia">
                <div class="titulo-citas">
                    <svg width="36" height="36" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M0 10C0 4.47715 4.47715 0 10 0H26C31.5228 0 36 4.47715 36 10V26C36 31.5228 31.5228 36 26 36H10C4.47715 36 0 31.5228 0 26V10Z" fill="#267373" fill-opacity="0.1"/>
                        <g clip-path="url(#clip0_1_1110)">
                            <path d="M18 13V18L21.3333 19.6667" stroke="#267373" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M18.0003 26.3333C22.6027 26.3333 26.3337 22.6024 26.3337 18C26.3337 13.3976 22.6027 9.66666 18.0003 9.66666C13.398 9.66666 9.66699 13.3976 9.66699 18C9.66699 22.6024 13.398 26.3333 18.0003 26.3333Z" stroke="#267373" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
                        </g>
                        <defs>
                            <clipPath id="clip0_1_1110">
                                <rect width="20" height="20" fill="white" transform="translate(8 8)"/>
                            </clipPath>
                        </defs>
                    </svg>
                    <?php
                        setlocale(LC_TIME, 'es_ES.UTF-8', 'es_ES', 'Spanish');
                        $objFecha=new DateTime($select);
                        $texto=strftime(" %d de %B de %Y", $objFecha->getTimestamp());
                    ?>
                    <p>Citas del <?=mb_convert_encoding($texto, 'UTF-8', 'ISO-8859-1')?></p>
                </div>
                <div class="btn">
                    <?=$programas_actuales?> citas
                </div>
            </div>
        </div>
        <hr class="separacion">

        <div class="caja-tabla">
            <table class="table-pacientes" style="margin: 2%">
                <thead class="fila-def">
                    <tr>
                        <td>Hora</td>
                        <td>Paciente</td>
                        <td>N° Historia</td>
                        <td>Motivo de Consulta</td>
                        <td>Estado</td>
                        <td>Acciones</td>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql="SELECT hora, CONCAT(P.nombres,' ',P.apellidos) AS NombreCompleto,P.numero_historia,C.motivo,C.tipo_consulta,C.estado
                            FROM  citas C
                            INNER JOIN perfil_paciente P ON P.id=C.paciente_id
                            WHERE C.medico_id=? AND C.fecha=?
                            ORDER BY C.hora ASC;";
                    $stmt=$conn->prepare($sql);
                    $stmt->bind_param("is", $user_id, $select); 
                    $stmt->execute();
                    $result = $stmt->get_result();

                    while($row=$result->fetch_assoc()):
                        $hora=date("h:i A", strtotime($row['hora']));
                        $estado=$row['estado'];
                        $clasefila=($estado=='Atendido') ? 'fila-atendido' : 'fila-pendiente';
                    ?>
                    <tr class="fila <?=$clasefila?>">
                        <td style="color: #005C5D"><?=$hora?></td>
                        <td><?=htmlspecialchars($row['NombreCompleto'])?></td>
                        <td><?=$row['numero_historia']?></td>
                        <td><?=htmlspecialchars($row['motivo'])?></td>
                        <td><?=$estado?></td>
                        <td style="justify-items: center;">
                            <?php if ($row['estado']==='Pendiente'): ?>
                                <button class="btn btn-atender">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M10.0002 1.33334H6.00016C5.63197 1.33334 5.3335 1.63182 5.3335 2.00001V3.33334C5.3335 3.70153 5.63197 4.00001 6.00016 4.00001H10.0002C10.3684 4.00001 10.6668 3.70153 10.6668 3.33334V2.00001C10.6668 1.63182 10.3684 1.33334 10.0002 1.33334Z" stroke="white" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M10.6665 2.66666H11.9998C12.3535 2.66666 12.6926 2.80713 12.9426 3.05718C13.1927 3.30723 13.3332 3.64637 13.3332 3.99999V13.3333C13.3332 13.6869 13.1927 14.0261 12.9426 14.2761C12.6926 14.5262 12.3535 14.6667 11.9998 14.6667H3.99984C3.64622 14.6667 3.30708 14.5262 3.05703 14.2761C2.80698 14.0261 2.6665 13.6869 2.6665 13.3333V3.99999C2.6665 3.64637 2.80698 3.30723 3.05703 3.05718C3.30708 2.80713 3.64622 2.66666 3.99984 2.66666H5.33317" stroke="white" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M8 7.33334H10.6667" stroke="white" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M8 10.6667H10.6667" stroke="white" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M5.3335 7.33334H5.34016" stroke="white" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M5.3335 10.6667H5.34016" stroke="white" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                                <p>Atender</p>
                                </button>
                            <?php else: ?>
                                <button class="btn btn-ver">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M10.0002 1.33334H6.00016C5.63197 1.33334 5.3335 1.63182 5.3335 2.00001V3.33334C5.3335 3.70153 5.63197 4.00001 6.00016 4.00001H10.0002C10.3684 4.00001 10.6668 3.70153 10.6668 3.33334V2.00001C10.6668 1.63182 10.3684 1.33334 10.0002 1.33334Z" stroke="white" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M10.6665 2.66666H11.9998C12.3535 2.66666 12.6926 2.80713 12.9426 3.05718C13.1927 3.30723 13.3332 3.64637 13.3332 3.99999V13.3333C13.3332 13.6869 13.1927 14.0261 12.9426 14.2761C12.6926 14.5262 12.3535 14.6667 11.9998 14.6667H3.99984C3.64622 14.6667 3.30708 14.5262 3.05703 14.2761C2.80698 14.0261 2.6665 13.6869 2.6665 13.3333V3.99999C2.6665 3.64637 2.80698 3.30723 3.05703 3.05718C3.30708 2.80713 3.64622 2.66666 3.99984 2.66666H5.33317" stroke="white" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M8 7.33334H10.6667" stroke="white" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M8 10.6667H10.6667" stroke="white" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M5.3335 7.33334H5.34016" stroke="white" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M5.3335 10.6667H5.34016" stroke="white" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                                <p>Ver Registro</p>
                                </button>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile;?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php
include '../includes/sidebar.php';       // Esto carga el menú lateral
?>

<svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
    <g opacity="0.5">
    <mask id="path-1-inside-1_1_1100" fill="white">
    <path d="M0 8C0 3.58172 3.58172 0 8 0H20C24.4183 0 28 3.58172 28 8V20C28 24.4183 24.4183 28 20 28H8C3.58172 28 0 24.4183 0 20V8Z"/>
    </mask>
    <path d="M8 0V1H20V0V-1H8V0ZM28 8H27V20H28H29V8H28ZM20 28V27H8V28V29H20V28ZM0 20H1V8H0H-1V20H0ZM8 28V27C4.13401 27 1 23.866 1 20H0H-1C-1 24.9706 3.02944 29 8 29V28ZM28 20H27C27 23.866 23.866 27 20 27V28V29C24.9706 29 29 24.9706 29 20H28ZM20 0V1C23.866 1 27 4.13401 27 8H28H29C29 3.02944 24.9706 -1 20 -1V0ZM8 0V-1C3.02944 -1 -1 3.02944 -1 8H0H1C1 4.13401 4.13401 1 8 1V0Z" fill="black" fill-opacity="0.1" mask="url(#path-1-inside-1_1_1100)"/>
    <path d="M16 18L12 14L16 10" stroke="#0A0A0A" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round"/>
    </g>
</svg>

