<?php
require_once '../includes/db_connection.php';
include '../includes/layout_header.php';
    //$fechahoy=date('Y-m-d');
    $fechahoy='2025-11-10';
    $sql="SELECT hora, CONCAT(P.nombres,' ',P.apellidos) AS NombreCompleto,P.dni,P.fecha_nacimiento,P.numero_historia,C.motivo,C.tipo_consulta,C.estado
        FROM  citas C
        INNER JOIN perfil_paciente P ON P.id=C.paciente_id
        WHERE C.medico_id=? AND C.fecha=?
        ORDER BY C.hora ASC";
    $stmt=$conn->prepare($sql);
    $stmt->bind_param("is", $user_id, $fechahoy); 
    $stmt->execute();
    $result = $stmt->get_result();

    setlocale(LC_TIME, 'es_ES.UTF-8', 'es_ES', 'Spanish');
    ?>
    <link rel="stylesheet" href="style-medico.css">
    <div class="top-datos">
        <h2><b>Pacientes de Hoy</b><br></h2>
        <?= mb_convert_encoding(strftime("%A, %d de %B de %Y"), 'UTF-8', 'ISO-8859-1'); ?>
    </div>
    <div class="paciente-dia">
        <div class="caja1">
            <div class="top-paciente">
                <svg width="36" height="36" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M0 10C0 4.47715 4.47715 0 10 0H26C31.5228 0 36 4.47715 36 10V26C36 31.5228 31.5228 36 26 36H10C4.47715 36 0 31.5228 0 26V10Z" fill="#267373" fill-opacity="0.1"/>
                    <path d="M21.3332 25.5V23.8333C21.3332 22.9493 20.982 22.1014 20.3569 21.4763C19.7317 20.8512 18.8839 20.5 17.9998 20.5H12.9998C12.1158 20.5 11.2679 20.8512 10.6428 21.4763C10.0177 22.1014 9.6665 22.9493 9.6665 23.8333V25.5" stroke="#267373" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M21.3335 10.6067C22.0483 10.792 22.6813 11.2094 23.1332 11.7934C23.5851 12.3774 23.8303 13.0949 23.8303 13.8333C23.8303 14.5718 23.5851 15.2893 23.1332 15.8733C22.6813 16.4573 22.0483 16.8747 21.3335 17.06" stroke="#267373" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M26.3335 25.5V23.8333C26.3329 23.0948 26.0871 22.3773 25.6346 21.7936C25.1821 21.2099 24.5486 20.793 23.8335 20.6083" stroke="#267373" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M15.4998 17.1667C17.3408 17.1667 18.8332 15.6743 18.8332 13.8333C18.8332 11.9924 17.3408 10.5 15.4998 10.5C13.6589 10.5 12.1665 11.9924 12.1665 13.8333C12.1665 15.6743 13.6589 17.1667 15.4998 17.1667Z" stroke="#267373" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <p>Lista de Pacientes del Día</p>
            </div>
        </div>
        <hr class="separacion">
        <div class="caja-tabla">
            <table class="table-pacientes">
                <thead class="fila-def">
                    <tr>
                        <td>Hora</td>
                        <td>Paciente</td>
                        <td>DNI</td>
                        <td>Edad</td>
                        <td>N° Historia</td>
                        <td>Motivo de Consulta</td>
                        <td>Estado</td>
                        <td>Tipo</td>
                        <td>Acciones</td>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    while($row=$result->fetch_assoc()):
                        $cumpleaños=new Datetime($row['fecha_nacimiento']);
                        $hoy=new Datetime();
                        $edad=$cumpleaños->diff($hoy)->y." años";
                        $hora=date("h:i A", strtotime($row['hora']));
                        $estado=$row['estado'];
                        $tipo=$row['tipo_consulta'];
                        $clasefila=($estado=='Atendido') ? 'fila-atendido' : 'fila-pendiente';
                    ?>
                    <tr class="fila <?=$clasefila?>">
                        <td style="color: #005C5D"><?=$hora?></td>
                        <td><?=htmlspecialchars($row['NombreCompleto'])?></td>
                        <td><?=$row['dni']?></td>
                        <td><?=$edad?></td>
                        <td><?=$row['numero_historia']?></td>
                        <td><?=htmlspecialchars($row['motivo'])?></td>
                        <td>
                            <div class="<?=$estado?>">
                                <?=$estado?>
                            </div>    
                        </td>
                        <td><?=$tipo?></td>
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
<?php
include '../includes/sidebar.php';       // Esto carga el menú lateral 
?>


