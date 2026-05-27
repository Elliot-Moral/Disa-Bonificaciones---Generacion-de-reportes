<?php
/*
Script para registro y manejo de bonificaciones para los profesores fuera de su horario labooral.
DROP TABLE IF EXISTS solicitudes.disabonificaciones;
CREATE TABLE solicitudes.disabonificaciones(
    IDBonificacion int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
    Solicita varchar(15) NOT NULL DEFAULT '',
    FSolicitud datetime DEFAULT NULL,
    Sucursal varchar(5) NOT NULL DEFAULT '',
    DocDocente varchar(15) NOT NULL DEFAULT '',
    Fecha date NOT NULL,
    ModoTrabajo varchar(12) NOT NULL DEFAULT 'PRESENCIAL', //se borra
    Observacion varchar(200), //se borra
    HoraIni time NOT NULL, //se borra
    HoraFin time NOT NULL, //se borra
    TotalHoras INT(11) NOT NULL DEFAULT 0, 
    ValorHora INT(11) NOT NULL DEFAULT 0, 
    ValorTotal INT(11) NOT NULL DEFAULT 0,
    Autoriza varchar(12),
    FAutoriza datetime,
    ObsAutoriza varchar(200),
    Rechazada tinyint(4) DEFAULT 0,
    Revision varchar(12),
    FRevision datetime,
    ObsRevision varchar(200),
    Finaliza varchar(12),
    FFinaliza datetime,
    ObsFinaliza varchar(200),
    Borrada TINYINT NOT NULL DEFAULT 0
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COMMENT='Se alamacenan las bonificaciónes para Docentes.';

// como debe de quedar en un tiempo futuro cuando los registros se hayan pagado.
CREATE TABLE solicitudes.disabonificaciones(
    IDBonificacion int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
    Solicita varchar(15) NOT NULL DEFAULT '',
    FSolicitud datetime DEFAULT NULL,
    Sucursal varchar(5) NOT NULL DEFAULT '',
    DocDocente varchar(15) NOT NULL DEFAULT '',
    TotalHoras INT(11) NOT NULL DEFAULT 0, 
    ValorHora INT(11) NOT NULL DEFAULT 0, 
    ValorTotal INT(11) NOT NULL DEFAULT 0,
    Autoriza varchar(12),
    FAutoriza datetime,
    ObsAutoriza varchar(200),
    Rechazada tinyint(4) DEFAULT 0,
    Revision varchar(12),
    FRevision datetime,
    ObsRevision varchar(200),
    Finaliza varchar(12),
    FFinaliza datetime,
    ObsFinaliza varchar(200),
    Borrada TINYINT NOT NULL DEFAULT 0
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COMMENT='Se alamacenan las bonificaciónes para Docentes.';

CREATE TABLE solicitudes.disaarchivos LIKE solicitudes.archivos

DROP TABLE IF EXISTS solicitudes.disabonificacionesdetalle;
CREATE TABLE solicitudes.disabonificacionesdetalle(
    IDBonificacionDetalle int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
    IDBonificacion int(11) NOT NULL DEFAULT 0,
    Fecha date NOT NULL,
    ModoTrabajo varchar(20) NOT NULL DEFAULT 'Presencial',
    Observacion varchar(200),
    HoraIni time NOT NULL,
    HoraFin time NOT NULL,
    TotalHoras INT(11) NOT NULL DEFAULT 0,
    ValorHora INT(11) NOT NULL DEFAULT 0, //este valor va en la tabla global.
    ValorTotal INT(11) NOT NULL DEFAULT 0,
    Borrada TINYINT NOT NULL DEFAULT 0,
    INDEX IDBonificacion (IDBonificacion)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COMMENT='Detalle de las horas reportadas dentro de cada registro de bonificación para Docentes.';

*/
include('../funciones.php');//Toca dejarla acá para evitar problemas con la validación de fechas date()
/****************************************************
Mostrar la pantalla de Finalización (Cierre) de la solicitud
****************************************************/
$TextoPuedeAdministrar='98381246,'.//George jefe tecnología
						'1233500539,'.//Diana Paola Gonzalez Disa
						'1022413117,'.// Diana Garnica 
						'1010171514,'.// Paul Cubillos
						'1121939126,'.//Andres dev
						'1233909122'//Eduardo dev
						;

//Los Cordinadores.
$TextoPuedeRevisar ='1023922257,'.// Mónica Lorena Bustamante Torres 
                    '88034925,'.// Jorge Maicol Caraballo Domínguez
                    '80062638,'.// Javier Hernán Gómez Sabogal
                    '79474054,'.// Roberto Buitrago Fuentes
                    '32838132,'.// Olga Rocio Ortega Gòmez
                    '52498325,'.// Yuliet del Pilar Saenz Guerra 
                    '37279731,'.// Luz Stella  Palencia Ochoa
                    '1022951049,'.// Julieth Carolina Hernández Pulido
                    '1026259726,'.// Yeniffer Martinez Pinilla
                    '1098634952,'.// Mayrely Vera Perez
                    '52663488,'.// Yeimy Paola Sevilla 
                    '29465216,'.// Carolina Romero Otálora
                    '52993582,'.// Adriana Parra Panadero
                    '1047426715,'.// ZUÑIGA ZUÑIGA ELI YESID
                    '45539603,'.// Luz Helena Beltrán
                    '52871254,'.// Nancy Paola Aguilar 
                    '1061704652,'.// Milton Andrés Ballesteros Morcillo 
                    '1140872170,'.// Fernando Vasquez Casadiegos
                    '1087128369,'.// Nolys Yohana Prado Montaño
                    '1122118121,'.// Diana Milena Gonzalez Leguizamo 
                    '7184384,'.// Omar Camilo García Soler
                    '1076650899,'.// MARÍA ADELA GUERRERO GARZÓN
                    '1022933320,'.// Jenny Andrea Téllez Ardila
						'xxxx'// 
								;




/*************************************************************
Función para envío de notificaciones según sea el caso
**************************************************************/
if(!function_exists('NotificacionSolicitud')){
    /*Envío notificación según el caso*/
    function NotificacionSolicitud($mysqli,$mIDSolicitud=0,$mTipo='', $sucursal){
        global $PrefBD;

        $sucursalCoordinador = array(
            '01,100'   => '1023922257', // Mónica Lorena Bustamante Torres 
            '03'       => '88034925',   // Jorge Maicol Caraballo Domínguez
            '08'       => '80062638',   // Javier Hernán Gómez Sabogal
            '10'       => '79474054',   // Roberto Buitrago Fuentes
            '11'       => '32838132',   // Olga Rocio Ortega Gòmez
            '13'       => '52498325',   // Yuliet del Pilar Saenz Guerra 
            '20'       => '1098634952', // Mayrely Vera Perez 
            '17'       => '1022951049', // Julieth Carolina Hernández Pulido
            '19'       => '1026259726', // Yeniffer Martinez Pinilla
            '21,819'   => '52663488',   // Yeimy Paola Sevilla
            '25'       => '29465216',   // Carolina Romero Otálora
            '26'       => '52993582',   // Adriana Parra Panadero
            '30'       => '1047426715', // ZUÑIGA ZUÑIGA ELI YESID
            '33'       => '45539603',   // Luz Helena Beltrán
            '34'       => '52871254',   // Nancy Paola Aguilar 
            '35'       => '1061704652', // Milton Andrés Ballesteros Morcillo 
            '38'       => '1140872170', // Fernando Vasquez Casadiegos
            '41'       => '1087128369', // Nolys Yohana Prado Montaño
            '51'       => '1122118121', // Diana Milena Gonzalez Leguizamo 
            '91'       => '7184384',    // Omar Camilo García Soler
            '98'       => '1076650899', // MARÍA ADELA GUERRERO GARZÓN
            '03,99,60' => '1022933320'  // Jenny Andrea Téllez Ardila 
        );

        // Buscar la cedula del cordinador segun la sucursal
        $cedulaCoordinador = null;
        $sucursalLimpia = trim($sucursal === NULL ? '100' : $sucursal);

        foreach ($sucursalCoordinador as $sucursales => $cedula) {
            $listaSucursales = array_map('trim', explode(',', $sucursales));
            if (in_array($sucursalLimpia, $listaSucursales)) {
                $cedulaCoordinador = $cedula;
                break;
            }
        }

        $QueriSol=" SELECT Sol.*,
                        S.NomSucursal, 
                        CONCAT(E.Nom,' ',E.Apellido1,' ',E.Apellido2) As NomSolicita, E.EmailI AS EmailISolicita,
                        CONCAT(EA.Nom,' ',EA.Apellido1,' ',EA.Apellido2) As NomAutoriza, EA.EmailI AS EmailIAutoriza,
                        CONCAT(ER.Nom,' ',ER.Apellido1,' ',ER.Apellido2) As NomRevision, ER.EmailI AS EmailIRevision,
                        CONCAT(EF.Nom,' ',EF.Apellido1,' ',EF.Apellido2) As NomFinaliza, EF.EmailI AS EmailIFinaliza,
                        CONCAT(ED.Nom,' ',ED.Apellido1) As NomDocente, ED.EmailI AS EmailIDocente,
                        CONCAT(EC.Nom,' ',EC.Apellido1,' ',EC.Apellido2) As NomCordianador, EC.EmailI AS EmailCordinador,
                        GROUP_CONCAT(DISTINCT DAY(SolDet.Fecha) ORDER BY DAY(SolDet.Fecha) SEPARATOR ', ') AS ListaDias,
                        COUNT(*) As NumeroRegistros
                    FROM ".$PrefBD."solicitudes.disabonificaciones Sol
                    LEFT JOIN ".$PrefBD."recursos.emplea E ON Sol.Solicita=E.Nit_CCE
                    LEFT JOIN ".$PrefBD."recursos.emplea EA ON Sol.Autoriza=EA.Nit_CCE
                    LEFT JOIN ".$PrefBD."recursos.emplea ER ON Sol.Revision=ER.Nit_CCE
                    LEFT JOIN ".$PrefBD."recursos.emplea EF ON Sol.Finaliza=EF.Nit_CCE
                    LEFT JOIN ".$PrefBD."recursos.emplea ED ON Sol.DocDocente=ED.Nit_CCE
                    LEFT JOIN ".$PrefBD."novasoft.sucursal S ON Sol.Sucursal=S.Sucursal
                    LEFT JOIN ".$PrefBD."recursos.emplea EC ON EC.Nit_CCE = '$cedulaCoordinador'
                    LEFT JOIN ".$PrefBD."solicitudes.disabonificacionesdetalle SolDet ON Sol.IDBonificacion=SolDet.IDBonificacion AND SolDet.Borrada=0
                    WHERE Sol.IDBonificacion=".intval($mIDSolicitud)." AND Sol.Borrada=0
                    GROUP BY Sol.IDBonificacion";

        $ResultSol = $mysqli->query($QueriSol) or die(mysqli_error($mysqli));
        if($RowSol = $ResultSol->fetch_assoc()){
            // --- ESTILOS ORIGINALES ---
            $DetallesEstilo = 'style="background-color: #f8fafc; border-radius: 8px; padding: 20px; margin: 20px 0; border: 1px solid #e2e8f0;"';
            $LabelEstilo = 'style="font-size: 12px; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px; padding-bottom: 2px;"';
            $DataEstilo = 'style="font-size: 15px; color: #1e293b; font-weight: 600; padding-bottom: 12px;"';

            $TablaDetalles = '
                <div ' . $DetallesEstilo . '>
                    <table width="100%" border="0" cellpadding="0" cellspacing="2">
                        <tr>
                            <td ' . $LabelEstilo . '>ID Registro</td>
                            <td ' . $LabelEstilo . '>Fecha Solicitud</td>
                        </tr>
                        <tr>
                            <td ' . $DataEstilo . '># ' . $RowSol['IDBonificacion'] . '</td>
                            <td ' . $DataEstilo . '>' . DarFechaHora($RowSol['FSolicitud']) . '</td>
                        </tr>
                        <tr>
                            <td ' . $LabelEstilo . '>Solicitado por</td>
                            <td ' . $LabelEstilo . '>Sucursal</td>
                        </tr>
                        <tr>
                            <td ' . $DataEstilo . '>' . $RowSol['NomSolicita'] . '</td>
                            <td ' . $DataEstilo . '>' . $RowSol['NomSucursal'] . '</td>
                        </tr>
                        <tr>
                            <td ' . $LabelEstilo . '>Docente Beneficiario</td>
                            <td ' . $LabelEstilo . '>Días Del Mes Registrados</td>
                        </tr>
                        <tr>
                            <td ' . $DataEstilo . '>' . $RowSol['NomDocente'] . ' - ' . $RowSol['DocDocente'] . '</td>
                            <td ' . $DataEstilo . '>' . $RowSol['ListaDias'] . '</td>
                        </tr>
                        <tr>
                            <td ' . $LabelEstilo . '>Número de Registros</td>
                            <td ' . $LabelEstilo . '>Valor Total</td>
                        </tr>
                        <tr>
                            <td ' . $DataEstilo . '>' . $RowSol['NumeroRegistros'] . '</td>
                            <td ' . $DataEstilo . ' style="color: #16a34a;">$' . number_format($RowSol['ValorTotal'], 0, ',', '.') . '</td>
                        </tr>
                    </table>
                </div>';

            // --- PREPARACIÓN DE NOTIFICACIONES ---
            $Notificaciones = [];

            if($mTipo == 'DebeAutorizar'){
                // Notificación para el Coordinador
                $Notificaciones[] = [
                    'Destinos' => $RowSol['EmailCordinador'],
                    'Sujeto' => "Nueva Solicitud de Bonificación por Autorizar",
                    'Color' => "#2563eb",
                    'Estado' => "Nueva Solicitud por Autorizar",
                    'Nombre' => $RowSol['NomCordianador'],
                    'Intro' => "Se le ha asignado como AUTORIZANTE de una SOLICITUD BONIFICACIÓN DISA, con los siguientes datos.",
                    'CasoExtra' => ''
                ];
                // Notificación para el Solicitante
                $Notificaciones[] = [
                    'Destinos' => $RowSol['EmailISolicita'],
                    'Sujeto' => "Solicitud de Bonificación creada y en estado de Autorización",
                    'Color' => "#16a34a",
                    'Estado' => "Solicitud en Trámite",
                    'Nombre' => $RowSol['NomSolicita'],
                    'Intro' => "Su solicitud de bonificación ha sido creada exitosamente y se encuentra en estado de autorización. En breve, el coordinador de su sucursal revisará la información y tomará una decisión al respecto. Por favor, esté atento a su correo para el seguimiento del proceso.",
                    'CasoExtra' => ''
                ];
            } elseif($mTipo == 'Autorizada'){
                // Notificación para el líder de investigación DISA
                $Notificaciones[] = [
                    'Destinos' => "asistentedisa@colegiosminutodedios.edu.co;asesorpedagogicodisa@colegiosminutodedios.edu.co;pbcubillos@colegiosminutodedios.edu.co",
                    'Sujeto' => "Nueva Solicitud de Bonificación por Revisar y Aprobar",
                    'Color' => "#16a34a",
                    'Estado' => "Nueva Solicitud por revisión y aprobación",
                    'Nombre' => "Líder de Investigación",
                    'Intro' => "Se le ha asignado como revisor@ a una SOLICITUD BONIFICACIÓN DISA, con los siguientes datos.",
                    'CasoExtra' => ''
                ];
                // Notificación para el Solicitante
                $Notificaciones[] = [
                    'Destinos' => $RowSol['EmailISolicita'],
                    'Sujeto' => "Confirmación de Autorización de Solicitud",
                    'Color' => "#16a34a",
                    'Estado' => "Solicitud en Trámite",
                    'Nombre' => $RowSol['NomSolicita'],
                    'Intro' => "Su solicitud de bonificación ha sido autorizada por su coordinador y ha sido enviada al líder de investigación para la respectiva revisión y aprobación. Por favor, esté atento a su correo para el seguimiento del proceso.",
                    'CasoExtra' => ''
                ];
            } elseif($mTipo == 'Aprobada'){
                // Notificación para la asistente DISA
                $Notificaciones[] = [
                    'Destinos' => "asistentedisa@colegiosminutodedios.edu.co",
                    'Sujeto' => "Nueva Solicitud de Bonificación por Finalizar",
                    'Color' => "#16a34a",
                    'Estado' => "Nueva Solicitud por finalizar",
                    'Nombre' => "Asistente DISA",
                    'Intro' => "Se le ha asignado como finalizadora a una SOLICITUD BONIFICACIÓN DISA, con los siguientes datos.",
                    'CasoExtra' => ''
                ];
                // Notificación para el Solicitante
                $casoExtra = '<div style="margin: 25px 0; padding: 15px; border-left: 4px solid #16a34a; background-color: #f0fdf4; border-radius: 4px;">
                                <table width="100%" border="0" cellpadding="0" cellspacing="0">
                                    <tr><td style="padding-bottom: 5px;"><span style="color: #166534; font-size: 12px; font-weight: bold; text-transform: uppercase;">Confirmación de Aprobación (Líder)</span></td></tr>
                                    <tr><td style="color: #1f1f1f; font-size: 14px;"><b>Aprobado por:</b> ' . $RowSol['NomRevision'] . '<br><b>Observación:</b> ' . ($RowSol['ObsRevision'] ?: 'Sin observaciones.') . '</td></tr>
                                </table></div>';
                $Notificaciones[] = [
                    'Destinos' => $RowSol['EmailISolicita'],
                    'Sujeto' => "Confirmación de Revisión de Solicitud por líder de investigación",
                    'Color' => "#16a34a",
                    'Estado' => "Solicitud Revisada y Aprobada",
                    'Nombre' => $RowSol['NomSolicita'],
                    'Intro' => "Le informamos que su solicitud de bonificación ha sido <b>Aprobada</b> exitosamente por el líder de investigación, y ha sido enviada a DISA para la respectiva finalización.",
                    'CasoExtra' => $casoExtra
                ];
            } elseif($mTipo == 'Finalizada'){
                // Notificación solo para el Solicitante
                $casoExtra = '<div style="margin: 25px 0; padding: 15px; border-left: 4px solid #16a34a; background-color: #f0fdf4; border-radius: 4px;">
                                <table width="100%" border="0" cellpadding="0" cellspacing="0">
                                    <tr><td><span style="color: #166534; font-size: 12px; font-weight: bold;">Finalizada por DISA</span><br><b>Por:</b> ' . $RowSol['NomFinaliza'] . '<br><b>Observación:</b> ' . ($RowSol['ObsRevision'] ?: 'Sin observaciones.') . ' </td></tr>
                                </table></div>';
                $Notificaciones[] = [
                    'Destinos' => $RowSol['EmailISolicita'],
                    'Sujeto' => "Solicitud Finalizada",
                    'Color' => "#16a34a",
                    'Estado' => "Solicitud Finalizada",
                    'Nombre' => $RowSol['NomSolicita'],
                    'Intro' => "Le informamos que su solicitud de bonificación ha sido <b>Finalizada</b> exitosamente.",
                    'CasoExtra' => $casoExtra
                ];
            } elseif($mTipo == 'Rechazada'){
                // Notificación solo para el Solicitante
                $Notificaciones[] = [
                    'Destinos' => $RowSol['EmailISolicita'],
                    'Sujeto' => "Solicitud Rechazada",
                    'Color' => "#dc2626",
                    'Estado' => "Solicitud Rechazada",
                    'Nombre' => $RowSol['NomSolicita'],
                    'Intro' => "Le informamos que su solicitud de bonificación ha sido <b>Rechazada</b>.",
                    'CasoExtra' => ''
                ];
            }

            // --- PROCESO DE ENVÍO CON EL DISEÑO ORIGINAL ---
            foreach ($Notificaciones as $notif) {
                $MensajeFinal = '
                    <div style="background-color: #f1f5f9; padding: 40px 10px; font-family: \'Segoe UI\', Helvetica, Arial, sans-serif;">
                        <table width="100%" border="0" cellpadding="0" cellspacing="0" style="max-width: 600px; margin: auto; background-color: #ffffff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                            <tr>
                                <td style="background-color: ' . $notif['Color'] . '; padding: 30px; text-align: center;">
                                    <h1 style="color: #ffffff; margin: 0; font-size: 22px; font-weight: 700;">' . $notif['Estado'] . '</h1>
                                    <p style="color: rgba(255,255,255,0.8); margin: 5px 0 0 0; font-size: 14px;">Sistema de Gestión DISA</p>
                                </td>
                            </tr>
                            <tr>
                                <td style="padding: 40px 30px;">
                                    <p style="font-size: 16px; color: #334155; margin-bottom: 25px;">Estimado(a) colaborador(a), <b>' . $notif['Nombre'] . '</b>.</p>
                                    <p style="font-size: 15px; color: #475569; line-height: 1.6;">' . $notif['Intro'] . '</p>
                                    
                                    ' . $TablaDetalles . '
                                    ' . $notif['CasoExtra'] . '

                                    <p style="font-size: 14px; color: #475569; margin: 25px 0;">
                                        Agradecemos su atención a este mensaje.<br><br>
                                        Cordialmente,<br>
                                        <b style="color: #1e3a8a;">DIRECCIÓN ADMINISTRATIVA</b>
                                    </p>

                                    <table width="100%" border="0" cellpadding="0" cellspacing="0">
                                        <tr>
                                            <td align="center" style="padding: 20px 0;">
                                                <a href="https://intranet.cemid.org/Solicitudes/disabonificacion.php?Filtrar=1&MostrarRegistro=&EsNuevo=&FiltroIDSolicitud='.$mIDSolicitud.'&FiltroDocente=&FiltroFecha1=&FiltroFecha2=&FiltroTipoSolicitud=&FiltroSucursal=" 
                                                    style="background-color: #1e3a8a; color: #ffffff; padding: 12px 20px; text-decoration: none; border-radius: 6px; font-weight: bold; font-size: 13px; display: inline-block;">
                                                    Gestionar Solicitud
                                                </a>
                                            </td>
                                        </tr>
                                    </table>

                                    <p style="font-size: 12px; color: #94a3b8; text-align: center; margin-top: 30px; border-top: 1px solid #f1f5f9; padding-top: 20px;">
                                        Este es un mensaje automático. Por favor no responda a este correo.
                                    </p>
                                </td>
                            </tr>
                        </table>
                    </div>';
                
                EnviarCorreo($mysqli, $notif['Destinos'], $notif['Sujeto'], $MensajeFinal, $Servicio, $CC, $CCo, $mFile);
            }
        }
    }
}


include ("../seguridad.php");
//Conectar a la Base de datos
$BaseDatos='solicitudes';
include ("../conexion_servidor.php");

//Variables generales para Opciones
$Color1="#0D4379"; //Enfasis1-Fondo
$Color2="#fff"; //Controles
$Color3="#F2F2F2"; //Texto claro
$Color4="#181818"; //Texto Oscuro
$Color5="#F7C91B"; //Enfasis2
$PuedeAdministrar=in_array($_SESSION['Usuario'],explode(",",$TextoPuedeAdministrar));

$PuedeConsultar=in_array($_SESSION['Usuario'],array(
				'xxxx',//Carlos Alfredo Sarmiento
                'XXX'//XXX
				 ));

$PuedeRevisar=in_array($_SESSION['Usuario'],explode(",",$TextoPuedeRevisar));

/**********VARIABLES DE ENTORNO************************************/
/*
DEFINO LOS TIPOS DE SERVICIO Y A QUIEN SE DEBEN ASIGNAR LAS SOLICITUDES EN PRIMERA INSTANCIA
*/
$mTipoSolicitud=array('Presencial',
                      'Presencial Y Virtual',
                      'Virtual'
                   );
/**********POSIBLES ESTADOS DE LAS SOLICITUDES************************************/
$mEstado['Recibida']='Recibida';
$mEstado['En Proceso-Autorizada']='En Proceso (Se está trabajando en ella)';
$mEstado['Rechazada']='Rechazada';
$mEstado['Finalizada']='Finalizada';
$mEstadoFisico=array('BUENO','REGULAR','MALO');
/**********FUNCIONES CONSUMO API MICROSOFT GRAPH ************************************/
/*A continuación el driveId del SharePoint de ArchivosSolicitudes*/
$driveId = 'b!MAzpYYJTbkGchOnN3_NGuhl4pXrCz_hLq1koBS4-Ji_MUtx1JBbAQohbz0YPvd0Y';
/*********************************************************************************************************
Buscar Usuario
**********************************************************************************************************/
if ($_GET['TipoGrabar']==md5('AjaxBuscarDocResponsable') and $_GET['term']){//Buscar un usuario por una combinación de teclas; term lo envia jqueri VÍA web
	echo "[";
	$Queri = "SELECT UPPER(CONCAT(Emp.Nom,' ',Emp.Apellido1,' ',Emp.Apellido2,'| - |',Emp.Nit_CCE)) AS NomUsuario
                FROM ".$PrefBD."recursos.emplea Emp
                WHERE Emp.Activo AND CONCAT(Emp.Nom,' ',Emp.Apellido1,' ',Emp.Apellido2,'|-|',Emp.Nit_CCE) LIKE '%".strtoupper($_GET['term'])."%'
                ORDER BY NomUsuario";
    $Result= $mysqli->query($Queri) or die(mysqli_error($mysqli));
	$contador = 0;
	while($Row = $Result->fetch_assoc()){
		if ($contador++ > 0) print ",";
		echo '"'.$Row['NomUsuario'].'"';
	}
	mysqli_close($mysqli);
	echo "]";
	exit;

/*********************************************************************************************************
Obtener Datos Usuario
**********************************************************************************************************/
}if ($_GET['TipoGrabar'] == md5('AjaxObtenerDatosDocResponsable')) {
    $usuarioSesion = strtoupper($_SESSION['Usuario']);

    $Queri = "SELECT 
                UPPER(CONCAT(Emp.Nom, ' ', Emp.Apellido1, ' ', Emp.Apellido2, '| - |', Emp.Nit_CCE)) AS NomUsuario, 
                TRIM(SUBSTRING_INDEX(Emp.Sucursal, ',', 1)) AS PrimeraSucursal
              FROM ".$PrefBD."recursos.emplea Emp
              WHERE CONCAT(Emp.Nom, ' ', Emp.Apellido1, ' ', Emp.Apellido2, '| - |', Emp.Nit_CCE) LIKE '%$usuarioSesion%'
              LIMIT 1";

    $Result = $mysqli->query($Queri) or die(mysqli_error($mysqli));
    
    $datos = []; // Creamos un arreglo vacío

    if ($Row = $Result->fetch_assoc()) {
        // Guardamos ambos datos en el arreglo
        $datos = [
            'NomUsuario'      => $Row['NomUsuario'],
            'PrimeraSucursal' => $Row['PrimeraSucursal']
        ];
    }

    // Cerramos conexión y devolvemos el JSON limpio
    mysqli_close($mysqli);
    echo json_encode($datos); 
    exit;

/*********************************************************************************************************
Buscar Sucursal.
**********************************************************************************************************/
}elseif ($_GET['TipoGrabar']==md5('AjaxBuscarSucursal') and $_GET['term']){
	echo "[";
	$Queri = "SELECT UPPER(CONCAT(s.sucursal,' - ', s.NomSucursal)) AS Sucursal
                FROM ".$PrefBD."novasoft.sucursal s
                WHERE CONCAT(s.sucursal,' - ', s. NomSucursal) LIKE '%".strtoupper($_GET['term'])."%'
                ORDER BY sucursal";
    $Result= $mysqli->query($Queri) or die(mysqli_error($mysqli));
	$contador = 0;
	while($Row = $Result->fetch_assoc()){
		if ($contador++ > 0) print ",";
		echo '"'.$Row['Sucursal'].'"';
	}
	mysqli_close($mysqli);
	echo "]";
	exit;

/******************************************************************************************************************************************
Retornar los datos de una Solicitud para cargarlos al editar.
*******************************************************************************************************************************************/
} elseif ($_GET['TipoModificar'] == md5('AjaxJorDatosSolicitud' . date('d')) and $_GET['IDBonificacion']) {

    $idBonificacion = intval($_GET['IDBonificacion']);

    $Queri = "
        SELECT 
            -- Datos de Cabecera (Se repetirán en cada fila del JOIN)
            Sol.FSolicitud,
            UPPER(CONCAT(E.Nom,' ',E.Apellido1,' ',E.Apellido2,'| - |',E.Nit_CCE)) AS Docente,
            UPPER(CONCAT(S.sucursal,' - ', S.NomSucursal)) AS Colegio,
            -- Datos de Detalle
            Det.IDBonificacionDetalle,
            Det.Fecha,
            Det.ModoTrabajo,
            Det.Observacion,
            Det.HoraIni,
            Det.HoraFin,
            Det.TotalHoras,
            Det.ValorTotal
        FROM solicitudes.disabonificaciones AS Sol
        INNER JOIN solicitudes.disabonificacionesdetalle AS Det 
            ON Sol.IDBonificacion = Det.IDBonificacion
        JOIN novasoft.sucursal AS S
            ON Sol.Sucursal = S.sucursal
        JOIN recursos.emplea AS E
            ON Sol.DocDocente = E.Nit_CCE
        WHERE Sol.IDBonificacion = $idBonificacion 
          AND Sol.Borrada = 0 
          AND Det.Borrada = 0";

    $Result = $mysqli->query($Queri) or die(mysqli_error($mysqli));
    
    $Array = [];
    $Detalles = [];

    while ($Row = $Result->fetch_assoc()) {
        // La primera vez, llenamos los datos generales de la cabecera
        if (empty($Array)) {
            $Array = [
                "Colegio"    => trim($Row['Colegio']),
                "Docente"    => trim($Row['Docente']),
                "FSolicitud" => trim($Row['FSolicitud']),
                "Detalles"   => []
            ];
        }

        // En cada iteración, añadimos el detalle al array correspondiente
        $Detalles[] = [
            "IDBonificacionDetalle" => $Row['IDBonificacionDetalle'],
            "Fecha"       => trim($Row['Fecha']),
            "ModoTrabajo" => trim($Row['ModoTrabajo']),
            "Observacion" => trim($Row['Observacion']),
            "HoraIni"     => trim($Row['HoraIni']),
            "HoraFin"     => trim($Row['HoraFin']),
            "TotalHoras"  => trim($Row['TotalHoras']),
            "ValorTotal"  => trim($Row['ValorTotal'])
        ];
    }

    if (!empty($Array)) {
        // Insertamos la lista de detalles dentro del objeto principal
        $Array['Detalles'] = $Detalles;
        echo json_encode($Array);
    } else {
        // Si no hay resultados (ID no existe o está borrado)
        echo json_encode(array("Mensaje" => "Error", "Detalle" => "No se encontraron registros activos"));
    }

    mysqli_close($mysqli);
    exit;

/******************************************************************************************************************************************
Grabar los datos de una Solicitud (Crear/Editar)
*******************************************************************************************************************************************/
}elseif($_POST['TipoGrabar']==md5('GrabarSolicitud'.date('d')) and $_POST['TipoModificar']==md5('JorGrabarSolicitud'.date('d'))){
    
    $Retorno="Hecho";
    //Optimizo las variables
    $Colegio=explode('- ',$_POST['Colegio']);
    $DocResponsable=explode('| - |',$_POST['DocResponsable']);
    $NumeroEventos = $_POST['numeroEventos'];

    //Validar que no exista otra solicitud en ese horario y en la misma fecha Elliot Moral
    if($_POST['IDSolicitud']=='Nuevo'){
      for ($i = 1; $i <= $NumeroEventos; $i++) {
          // 1. Capturar datos del POST
          $FechaClaseEvento = $mysqli->real_escape_string($_POST['FechaClase' . $i]);
          $HoraInicioEvento = $mysqli->real_escape_string($_POST['HoraInicio' . $i]);
          $HoraFinalEvento  = $mysqli->real_escape_string($_POST['HoraFinal' . $i]);

          // IDEvento actual (si estás editando) para no validarse contra sí mismo
          $IDActual = isset($IDEvento) ? $IDEvento : 0; 

          // 2. Consulta de cruce de horarios (Cabecera + Detalle)
          $checkQuery = "
              SELECT m.IDBonificacion, d.HoraIni, d.HoraFin
              FROM {$PrefBD}solicitudes.disabonificacionesdetalle d
              JOIN {$PrefBD}solicitudes.disabonificaciones m ON d.IDBonificacion = m.IDBonificacion
              WHERE m.DocDocente = '" . $mysqli->real_escape_string($DocResponsable[1]) . "'
                AND d.Fecha = '$FechaClaseEvento'
                AND m.Borrada = 0 AND d.Borrada = 0
                AND m.IDBonificacion <> '$IDActual'
                AND (
                  ('$HoraInicioEvento' < d.HoraFin AND '$HoraFinalEvento' > d.HoraIni)
                )
              LIMIT 1";

          $checkResult = $mysqli->query($checkQuery) or die($mysqli->error);

          if ($checkResult->num_rows > 0) {
              $cruce = $checkResult->fetch_assoc();
              // Detener todo si hay un choque
              die("Ya existe una solicitud en ese rango de tiempo para el evento del día " . FormatearFecha($FechaClaseEvento) . " entre las " . $cruce['HoraIni'] . " y " . $cruce['HoraFin'] . ".");                mysqli_close($mysqli);
              exit;
          }
      }
    }

    // validar si la fecha de clase esta entre ayer y hoy. se desabilito para por peticion de Diana Gonzales.
    // if (!empty($FechaClase)) {
    //     $fechaSeleccionada = new DateTime($FechaClase);
    //     $fechaSeleccionada->setTime(0, 0, 0); 

    //     $hoy = new DateTime('today');     
    //     $ayer = new DateTime('yesterday'); 

    //     if ($fechaSeleccionada != $hoy && $fechaSeleccionada != $ayer) {
    //         die("Solo se permite el registro de hoy o el día anterior.");
    //     }
    // } else {
    //     die("La fecha es obligatoria.");
    // }

	if($_POST['IDSolicitud']=='Nuevo'){
        $EsNueva=true;

        $TotalHorasFinal = 0;
        for($i=1; $i<=$NumeroEventos; $i++){
            $TotalHorasEvento = $_POST['TotalHoras'.$i];
            $TotalHorasFinal += intval($TotalHorasEvento);
        }

        /*CREO EL REGISTRO DE LA SOLICITUD*/
        $QueriGrabar = "INSERT INTO ".$PrefBD."solicitudes.disabonificaciones( 
                Solicita,
                FSolicitud,
                Sucursal,
                DocDocente,
                TotalHoras
                ) VALUES (
                    '".$_SESSION['Usuario']."',
                    SYSDATE(),
                    '".$Colegio[0]."',
                    '".$DocResponsable[1]."',
                    '".$TotalHorasFinal."'
                )";
        $ResultGrabar = $mysqli->query($QueriGrabar) or die(mysqli_error($mysqli));
		     $_POST['IDSolicitud']=$mysqli->insert_id;
    }
	if($_POST['IDSolicitud']>0){
          
            $IDbonificacionPrincipal = $_POST['IDSolicitud'];

            $TotalHorasFinal = 0;
            for($i=1; $i<=$NumeroEventos; $i++){
                $TotalHorasEvento = $_POST['TotalHoras'.$i];
                $TotalHorasFinal += intval($TotalHorasEvento);
            }

            // actualizar el total de horas en la tabla principal cada vez que se grabe un detalle, 
            // para mantener la información sincronizada
            $updateHorasQuery = "UPDATE ".$PrefBD."solicitudes.disabonificaciones 
            SET TotalHoras = '$TotalHorasFinal' WHERE IDBonificacion = '$IDbonificacionPrincipal'";
            $mysqli->query($updateHorasQuery) or die(mysqli_error($mysqli));

            for($i=1; $i<=$NumeroEventos; $i++){
                $FechaClaseEvento = $_POST['FechaClase'.$i];
                $ModalidadEvento  = $_POST['Modalidad'.$i];
                $DescripcionClaseEvento = $_POST['DescripcionClase'.$i];
                $HoraInicioEvento = $_POST['HoraInicio'.$i];
                $HoraFinalEvento = $_POST['HoraFinal'.$i];
                $TotalHoras        = $_POST['TotalHoras'.$i];
                $idDetalle = $_POST['idDetalle'.$i];

                if ($idDetalle != '') {
                // --- BLOQUE UPDATE ---
                $QueriGrabar = "UPDATE ".$PrefBD."solicitudes.disabonificacionesdetalle SET 
                                Fecha       = " . ($FechaClaseEvento ? "'$FechaClaseEvento'" : "NULL") . ",
                                ModoTrabajo = '$ModalidadEvento',
                                Observacion = '$DescripcionClaseEvento',
                                HoraIni     = " . ($HoraInicioEvento ? "'$HoraInicioEvento'" : "NULL") . ",
                                HoraFin     = " . ($HoraFinalEvento ? "'$HoraFinalEvento'" : "NULL") . ",
                                TotalHoras  = '$TotalHoras'
                                WHERE IDBonificacionDetalle = '" . intval($idDetalle) . "'";
                // ¡IMPORTANTE!: Esta línea estaba comentada, por eso no actualizaba
                $ResultGrabar = $mysqli->query($QueriGrabar) or die(mysqli_error($mysqli));

                } else {
                    // --- BLOQUE INSERT ---
                    // Eliminamos .$Filtrico porque causaba error de sintaxis en el INSERT
                    $QueriGrabar = "INSERT INTO ".$PrefBD."solicitudes.disabonificacionesdetalle ( 
                                        IDBonificacion,
                                        Fecha,
                                        ModoTrabajo,
                                        Observacion,
                                        HoraIni,
                                        HoraFin,
                                        TotalHoras
                                    ) VALUES (
                                        '$IDbonificacionPrincipal',
                                        " . ($FechaClaseEvento ? "'$FechaClaseEvento'" : "NULL") . ",
                                        '$ModalidadEvento',
                                        '$DescripcionClaseEvento',
                                        " . ($HoraInicioEvento ? "'$HoraInicioEvento'" : "NULL") . ",
                                        " . ($HoraFinalEvento ? "'$HoraFinalEvento'" : "NULL") . ",
                                        '$TotalHoras'
                                    )";
                    
                    $ResultGrabar = $mysqli->query($QueriGrabar) or die(mysqli_error($mysqli));
                }
            } 
	}


    // Creo un registro de Evento.
    $QueriGrabar = "INSERT INTO ".$PrefBD."solicitudes.eventos(usuario,Modulo,Tipo,Observaciones,Fecha,IP)
                        VALUES
                        ('".$_SESSION['Usuario']."','DISA BONIFICACIONES','CREAR/EDITAR SOLICITUD','IDSolicitud=".$_POST['IDSolicitud']."',SYSDATE(),'".$_SESSION['IPAcceso']."')";
    $ResultGrabar = $mysqli->query($QueriGrabar) or die(mysqli_error($mysqli));
    
    if($EsNueva){
        NotificacionSolicitud($mysqli,$_POST['IDSolicitud'],'DebeAutorizar', $Colegio[0]);
    }

    mysqli_close($mysqli);
    echo  $Retorno.$_POST['IDSolicitud'];

    exit;

/******************************************************************************************************************************************
Consultar una Solicitud JorMostrarConsultarSolicitud Ver Detalles
*******************************************************************************************************************************************/
}elseif($_GET['TipoModificar']==md5('JorMostrarConsultarSolicitud'.date('d')) and $_GET['IDSolicitud']){

    // DEFINICIÓN DE FUNCIONES (Fuera del flujo condicional para evitar errores de re-declaración)
    function MensajeSegunEstado($Rechazada, $etapa, $nombre){
        $estado = $Rechazada == 1 ? 'No Continua' : 'En proceso';
        if($etapa == 'autoriza' || $etapa === 'revision' || $etapa === 'finaliza'){
            return $nombre != "" ?  $nombre : $estado;
        }
    }

    // ÚNICA CONSULTA: Trae los datos de la cabecera y sus detalles relacionados en un solo viaje
    $QueriSol = "
        SELECT 
            -- Datos de la Cabecera
            Sol.IDBonificacion,
            Sol.Solicita,
            Sol.FSolicitud,
            Sol.Sucursal,
            Sol.DocDocente,
            Sol.ValorHora,
            Sol.ValorTotal,
            Sol.TotalHoras AS TotalHorasGlobal,
            Sol.Autoriza,
            Sol.FAutoriza,
            Sol.ObsAutoriza,
            Sol.Revision,
            Sol.FRevision,
            Sol.ObsRevision,
            Sol.Finaliza,
            Sol.FFinaliza,
            Sol.ObsFinaliza,
            Sol.Rechazada,
            IF(Sol.Rechazada=1,'Rechazada',IF(Sol.FFinaliza>0,'Finalizada',IF(Sol.FAutoriza>0,'En Proceso-Autorizada','Recibida'))) AS Estado,
            IF(CURDATE() <= DATE_ADD(Sol.FSolicitud, INTERVAL 7 DAY), 1, 0) AS Editable,
            
            -- Nombres del Personal
            UPPER(CONCAT_WS(' ', E.Nom, E.Apellido1, E.Apellido2)) AS NomDocente,
            E.Cargo,
            UPPER(CONCAT_WS(' ', EA.Nom, EA.Apellido1, EA.Apellido2)) AS NomAutoriza,
            UPPER(CONCAT_WS(' ', ER.Nom, ER.Apellido1, ER.Apellido2)) AS NomRevisa,
            UPPER(CONCAT_WS(' ', EF.Nom, EF.Apellido1, EF.Apellido2)) AS NomFinaliza,
            REPLACE(CONCAT(UPPER(LEFT(S.NomSucursal, 1)), LOWER(SUBSTR(S.NomSucursal, 2))), 'dios', 'Dios') AS NomCole,

            -- Datos del Detalle (Actividades)
            DD.IDBonificacionDetalle,
            DD.Fecha AS FechaDetalle,
            DD.ModoTrabajo AS ModoTrabajoDetalle,
            DD.Observacion AS ObservacionDetalle,
            DD.HoraIni AS HoraIniDetalle,
            DD.HoraFin AS HoraFinDetalle,
            DD.TotalHoras AS TotalHorasDetalle,
            DD.ValorTotal AS ValorTotalDetalle
            
        FROM solicitudes.disabonificaciones AS Sol
        JOIN novasoft.sucursal AS S ON Sol.Sucursal = S.sucursal
        JOIN recursos.emplea AS E ON Sol.DocDocente = E.Nit_CCE
        LEFT JOIN recursos.emplea AS EA ON Sol.Autoriza = EA.Nit_CCE
        LEFT JOIN recursos.emplea AS ER ON Sol.Revision = ER.Nit_CCE
        LEFT JOIN recursos.emplea AS EF ON Sol.Finaliza = EF.Nit_CCE
        LEFT JOIN solicitudes.disabonificacionesdetalle AS DD ON Sol.IDBonificacion = DD.IDBonificacion AND DD.Borrada = 0
        WHERE Sol.IDBonificacion = " . intval($_GET['IDSolicitud']) . "
          AND Sol.Borrada = 0";

    $ResultSol = $mysqli->query($QueriSol) or die(mysqli_error($mysqli));

    // Almacenamos todas las filas en un array para poder leer la cabecera y luego recorrer los detalles tranquilamente
    $Filas = [];
    while ($Fila = $ResultSol->fetch_assoc()) {
        $Filas[] = $Fila;
    }

    if(count($Filas) > 0){ 
        // Usamos la primera fila para extraer los datos globales de la cabecera
        $RowSol = $Filas[0]; 
        ?>
        
        <div class="subContainerGrid__detalles">

            <div class="contenedorizquierdo__detalles">
                <div class="contentDataUser">
                    <div class="head__detalles">
                        <div class="head__top-row">
                            <span class="badge-cargo"><?php echo $RowSol['Cargo']; ?></span>
                            <div class="idHead__detalles">
                                <p>ID <span>#<?php echo $RowSol['IDBonificacion']; ?></span></p>
                            </div>

                            <div class="estadoDocument__detalles">
                                <label>Estado</label>
                                <p><?php echo '<b '.($RowSol['Estado']=='Rechazada' ? 'style="color: red"' : '').'>'.$RowSol['Estado'].'</b>'; ?></p>
                            </div>
                        </div>
                        
                        <div class="head__main-info">
                            <h2 class="title__detalles"><?php echo $RowSol['NomDocente']; ?></h2>
                            <div class="subtitle__detalles">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#05437A" stroke-width="2" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="12" cy="7" r="4"></circle>
                                </svg>
                                <span>Registro de Bonificación Docente</span>
                            </div>
                        </div>
                    </div>
            
                    <div class="subContentInfo__detalles">
                        <div class="InfoBasica__detalles">
                            <div class="infoBasicaCard__detalles">
                                <p>Documento</p>
                                <p><?php echo FormatearDocumento($RowSol['DocDocente']); ?></p>
                            </div>
                            <div class="infoBasicaCard__detalles">
                                <p>Sucursal</p>
                                <p><?php echo $RowSol['Sucursal']; ?> - <?php echo $RowSol['NomCole']; ?></p>
                            </div>
                            <div class="infoBasicaCard__detalles">
                                <p>Fecha</p>
                                <p><?php echo FormatearFecha($RowSol['FSolicitud']); ?></p>
                            </div>
                            <div class="infoValores__detalles">
                              <div class="infoBasicaCard__detalles">
                                <p>Total Horas</p>
                                <p class="totalHoras__detalles" id="TotalHorasText<?php echo $RowSol['IDBonificacion']; ?>"><?php echo $RowSol['TotalHorasGlobal']; ?></p>
                              </div>
                              <div class="infoBasicaCard__detalles">
                                <p>Valor Hora</p>
                                <p class="valorHora__detalles">$<?php echo FormatearDocumento($RowSol['ValorHora']); ?></p> 
                              </div>
                              <div class="infoBasicaCard__detalles">
                                <p>Total Pago</p>
                                <p class="totalPago__detalles">$<?php echo FormatearDocumento($RowSol['ValorTotal']); ?></p>
                              </div>
                            </div>
                        </div>

                        <div class="numeroEventos__detalles">
                            <?php 
                            $i = 1;
                            foreach ($Filas as $RowDet) { 
                                // Si la solicitud no tiene detalles asociados, el LEFT JOIN traerá estos campos como NULL
                                if (is_null($RowDet['IDBonificacionDetalle'])) {
                                    continue;
                                }
                                ?>
                                <div class="container__card__detalles">
                                    <div class="cardEventoHead__detalles <?php if($i > 1) echo 'cardEventoRounded'; ?>" id="headEvento<?php echo $i; ?>" onclick="monstrarDetallesEvento(this)">
                                        <div class="iconEvento__detalles">
                                            <svg class="calendarIcon__detalles" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="#ffffff" viewBox="0 0 24 24" >
                                                <path d="M19 4h-2V2h-2v2H9V2H7v2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2M5 20V8h14V6v14z"></path>
                                            </svg>
                                            <span><?php echo $RowDet['FechaDetalle']; ?> | <?php echo $RowDet['TotalHorasDetalle']; ?> <?php echo $RowDet['TotalHorasDetalle'] == 1 ? 'Hora' : 'Horas'; ?></span>
                                        </div>
                                        <div class="textoEvento__detalles">
                                            <div>
                                              <p><?php echo $RowDet['ModoTrabajoDetalle']; ?></p>
                                            </div>
                                            <?php if($RowSol['Editable'] && $RowSol['Estado'] != 'Rechazada' && $RowSol['FAutoriza'] == NULL && $i != 1){ ?>
                                              <div onclick="eliminarDetalleEvento(this, <?php echo $RowSol['IDBonificacion']; ?>)" id="<?php echo $RowDet['IDBonificacionDetalle']; ?>" class="inconHeadDelete__detalles">
                                                <svg  xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="#ffffff" viewBox="0 0 24 24" >
                                                  <path d="M17 6V4c0-1.1-.9-2-2-2H9c-1.1 0-2 .9-2 2v2H2v2h2v12c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V8h2V6zM9 4h6v2H9zM6 20V8h12v12z"></path><path d="M9 10h2v8H9zm4 0h2v8h-2z"></path>
                                                </svg>
                                              </div><?php
                                             } ?>
                                        </div>
                                    </div>
                                    
                                    <div class="cardEventoBody__detalles <?php if($i > 1) echo 'hidden'; ?>" id="bodyEvento<?php echo $i; ?>">
                                        <div class=" eventoTexto__detalles">
                                          <div class="containercard__detalles">
                                            <div class="cardsbody__detalles cardEvento__01">
                                                <div class="iconEvento__detalles ">
                                                    <svg class="iconDetalleEvento__detalles" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="#2563EB" viewBox="0 0 24 24" >
                                                        <path d="M19 4h-2V2h-2v2H9V2H7v2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2M5 20V8h14V6v14z"></path>
                                                    </svg>
                                                </div>
                                                <div class="textoCard__detalles">
                                                    <p>Fecha</p>
                                                    <span><?php echo $RowDet['FechaDetalle']; ?></span>
                                                </div>
                                            </div>

                                            <div class="cardsbody__detalles cardEvento__02">
                                                <div class="iconEvento__detalles">
                                                    <svg class="iconDetalleEvento__detalles" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="#10B981" viewBox="0 0 24 24" >
                                                        <path d="M12 2C6.58 2 2 6.58 2 12s4.58 10 10 10 10-4.58 10-10S17.42 2 12 2m0 18c-4.34 0-8-3.66-8-8s3.66-8 8-8 8 3.66 8 8-3.66 8-8 8"></path><path d="M13 7h-2v6h6v-2h-4z"></path>
                                                    </svg>
                                                </div>
                                                <div class="textoCard__detalles">
                                                    <p>Hora de inicio</p>
                                                    <span><?php echo $RowDet['HoraIniDetalle']; ?></span>
                                                </div>
                                            </div>

                                            <div class="cardsbody__detalles cardEvento__03">
                                                <div class="iconEvento__detalles">
                                                    <svg class="iconDetalleEvento__detalles" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="#F59E0B" viewBox="0 0 24 24" >
                                                        <path d="M12 2C6.58 2 2 6.58 2 12s4.58 10 10 10 10-4.58 10-10S17.42 2 12 2m0 18c-4.34 0-8-3.66-8-8s3.66-8 8-8 8 3.66 8 8-3.66 8-8 8"></path><path d="M13 7h-2v6h6v-2h-4z"></path>
                                                    </svg>
                                                </div>
                                                <div class="textoCard__detalles">
                                                    <p>Hora de finalización</p>
                                                    <span><?php echo $RowDet['HoraFinDetalle']; ?></span>
                                                </div>
                                            </div>

                                            <div class="cardsbody__detalles cardEvento__04">
                                                <div class="iconEvento__detalles">
                                                    <svg class="iconDetalleEvento__detalles" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="#8E61F6" viewBox="0 0 24 24" >
                                                        <path d="m21.49 7.13-9-5a.99.99 0 0 0-.97 0l-9.01 5C2.19 7.31 2 7.64 2 8s.2.7.51.87l9 5c.15.08.32.13.49.13s.33-.04.49-.13l9-5c.32-.18.51-.51.51-.87s-.2-.7-.51-.87M12 11.86 5.06 8 12 4.14 18.94 8z"></path><path d="M12 18c.17 0 .33-.04.49-.13l9-5-.97-1.75-8.51 4.73-8.52-4.72-.97 1.75 9 5c.15.08.32.13.49.13Z"></path><path d="M11.51 21.87c.15.08.32.13.49.13s.33-.04.49-.13l9-5-.97-1.75-8.51 4.73-8.52-4.72-.97 1.75 9 5Z"></path>
                                                    </svg>
                                                </div>
                                                <div class="textoCard__detalles">
                                                    <p>Horas laboradas</p>
                                                    <span><?php echo $RowDet['TotalHorasDetalle']; ?></span>
                                                </div>
                                            </div>
                                          </div>
                                        </div>
                                        <div class=" decription__detalles">
                                            <div class="cardsbody__detalles">
                                                <div class="lineaIzquierdaCard__detelles"></div>
                                                <div class="textoCard__detalles">
                                                    <h4>Descripción</h4>
                                                    <p><?php echo $RowDet['ObservacionDetalle']; ?></p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php 
                            $i++;
                            } ?>
                        </div>
                    </div>
                </div>

                <div class="containerCards__Control">
                    <div class="card__Control infoCard__detalles">
                        <div class="headCard__Contro">
                            <label>Autoriza</label>
                            <span><?php echo FormatearFecha($RowSol['FAutoriza']); ?></span>
                        </div>
                        <p>Coordinador colegio</p>
                        <div class="infoCard__Contro">
                            <p><?php echo MensajeSegunEstado($RowSol['Rechazada'], 'autoriza', $RowSol['NomAutoriza']);?></p>
                            <p><?php echo $RowSol['ObsAutoriza']; ?></p>
                        </div>
                    </div>
                    <div class="card__Control infoCard__detalles">
                        <div class="headCard__Contro ">
                            <label>Revisión y aprobación</label>
                            <span><?php echo FormatearFecha($RowSol['FRevision']); ?></span>
                        </div>
                        <p>(Líder de Investigación)</p>
                        <div class="infoCard__Contro">
                            <p><?php echo MensajeSegunEstado($RowSol['Rechazada'], "revision", $RowSol['NomRevisa']);?></p>
                            <p><?php echo $RowSol['ObsRevision']; ?></p>
                        </div>
                    </div>
                    <div class="card__Control infoCard__detalles">
                        <div class="headCard__Contro ">
                            <label>Finaliza</label>
                            <span><?php echo FormatearFecha($RowSol['FFinaliza']); ?></span>
                        </div>
                        <p>Asistente DISA</p>
                        <div class="infoCard__Contro">
                            <p><?php echo MensajeSegunEstado($RowSol['Rechazada'], "finaliza", $RowSol['NomFinaliza']);?></p>
                            <p><?php echo $RowSol['ObsFinaliza']; ?></p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="contenedorDerecho__detalles">
                <label>Documentos Adjuntos:</label>
                <div class="contentDerecho__detalles">
                    <div class="infoContentDocumento__detalles">
                        <?php
                        // Nota: Esta queda separada porque apunta a una lógica de archivos dinámicos adjuntos
                        $QueriFile = "SELECT * FROM solicitudes.disaarchivos 
                                    WHERE Aplicacion='DISA BONIFICACIO' 
                                    AND IDReferencia='".$RowSol['IDBonificacion']."' 
                                    AND Borrada=0";
                        $ResultFile = $mysqli->query($QueriFile) or die(mysqli_error($mysqli));

                        if ($ResultFile->num_rows > 0) {
                            while ($RowFile = $ResultFile->fetch_assoc()) { ?>
                                <div class="cardDocuent__detalles">
                                    <div class="infoDocumento__detalles">
                                        <p class="file-name">
                                            <label>Nombre:</label>
                                            <a href="<?php echo $RowFile['URL']; ?>" target="_blank">
                                                <?php echo $RowFile['Nombre']; ?>
                                            </a>
                                        </p>
                                        <p class="file-date"><?php echo DarFechaHora($RowFile['Fecha']); ?></p>
                                    </div>
                                    
                                    <div class="iconDocumento__detalles">
                                        <span class="btn-icon" onClick="ObtenerAccesoArchivo('<?php echo $RowFile['IDArchivo']; ?>');">
                                            <box-icon name='link' color="#5062d9"></box-icon>
                                        </span>

                                        <?php if ($PuedeAdministrar || $PuedeRevisar): ?>
                                            <span class="btn-icon btn-delete" onClick="BorrarArchivo('<?php echo $RowFile['IDArchivo']; ?>','<?php echo $RowSol['IDBonificacion']; ?>');">
                                                <box-icon class="iconDocumento__iconBox" name='trash' color="#ca1b1b"></box-icon>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php }
                        } else {
                            echo '
                            <div class="empty-state">
                                <p>No se han adjuntado archivos a esta solicitud.</p>
                            </div>';
                        }
                        ?>
                    </div>

                    <div>
                        <?php if ($RowSol['Editable'] and ($RowSol['FAutoriza'] < 0 || $RowSol['FAutoriza'] == Null ) || ($PuedeAdministrar || $PuedeRevisar)) { ?>
                            <label>Subir Soportes</label>
                            
                            <div id="uploadZone" class="drop-zone">
                                <div class="drop-zone__content">
                                    <div class="drop-zone__icon">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                                            <polyline points="17 8 12 3 7 8"/>
                                            <line x1="12" y1="3" x2="12" y2="15"/>
                                        </svg>
                                    </div>
                                    <div class="drop-zone__text">
                                        <strong>Arrastra y suelta</strong> tus archivos aquí
                                        <span>o haz clic para seleccionarlos (PDF / Imágenes)</span>
                                    </div>
                                    <button type="button" class="btn-select">Seleccionar archivos</button>
                                </div>
                                <input id="fileInput" name="fileInput[]" type="file" accept="application/pdf,image/*" multiple onchange="MonstrarNombreFile()"/>
                            </div>
                            <div id="uploadMsg" class="alert-message" style="display:none;"></div>
                            <div class="file-help" id="nameFileZone"></div>
                            <div id="preview" class="preview-grid"></div>
                            <div class="contenedor__zone">
                                <button id="bottonZone" type="button" class="bottonBase bottonZone" onClick="EnviarFilesSolicitud(<?php echo intval($_GET['IDSolicitud'])?>)">Enviar Soportes</button>
                            </div>
                        <?php } ?>
                    </div>

                </div>
            </div>

        </div>

    <?php
    } else {
        echo "Error en la consulta o la solicitud no existe.";
    }
    mysqli_close($mysqli);
    echo $Retorno.$_POST['IDSolicitud'];
    exit;

/******************************************************************************************************************************************
Solicitar Autorización de la Solicitud
*******************************************************************************************************************************************/
}elseif ($_POST['TipoGrabar'] == 'GrabarAutorizacion' and $_POST['TipoModificar'] == md5('JorGrabarAutorizacion' . date('d')) and $_POST['IDSolicitudAutorizar']){
	/*Optimizar Variables*/
    $QueriGrabar = "UPDATE ".$PrefBD."solicitudes.disabonificaciones
            SET Autoriza='".$_SESSION['Usuario']."',
                FAutoriza=SYSDATE(),
                ObsAutoriza='".addslashes($_POST['ObsAutoriza'])."'
            WHERE IDBonificacion=" . intval($_POST['IDSolicitudAutorizar']) . "
            LIMIT 1";
    $ResultGrabar = $mysqli->query($QueriGrabar) or die(mysqli_error($mysqli));
    $QueriGrabar = "INSERT INTO ".$PrefBD."solicitudes.eventos(usuario,Modulo,Tipo,Observaciones,Fecha,IP)
                    VALUES
                    ('".$_SESSION['Usuario']."','DISA BONIFICACIONES','AUTORIZAR SOLICITUD','IDSolicitud=".$_POST['IDSolicitudAutorizar']."',SYSDATE(),'".$_SESSION['IPAcceso']."')";
    $ResultGrabar = $mysqli->query($QueriGrabar) or die(mysqli_error($mysqli));
    NotificacionSolicitud($mysqli,$_POST['IDSolicitudAutorizar'],'Autorizada', NULL);
    mysqli_close($mysqli);
    exit;

/******************************************************************************************************************************************
JorGrabarRechazar
*******************************************************************************************************************************************/
}elseif ($_POST['TipoGrabar'] == 'GrabarRechazar' and $_POST['TipoModificar'] == md5('JorGrabarRechazar' . date('d')) and $_POST['IDSolicitudRechazar']){
    $QueriGrabar = "UPDATE ".$PrefBD."solicitudes.disabonificaciones
            SET Rechazada=1,
                Autoriza='".$_SESSION['Usuario']."',
                FAutoriza=SYSDATE(),
                ObsAutoriza='".addslashes($_POST['ObsRechazar'])."'
            WHERE IDBonificacion=" . intval($_POST['IDSolicitudRechazar']) . "
            LIMIT 1";
    $ResultGrabar = $mysqli->query($QueriGrabar) or die(mysqli_error($mysqli));
    $QueriGrabar = "INSERT INTO ".$PrefBD."solicitudes.eventos(usuario,Modulo,Tipo,Observaciones,Fecha,IP)
                    VALUES
                    ('".$_SESSION['Usuario']."','DISA BONIFICACIONES','RECHAZAR SOLICITUD','IDSolicitud=".$_POST['IDSolicitudRechazar']."',SYSDATE(),'".$_SESSION['IPAcceso']."')";
    $ResultGrabar = $mysqli->query($QueriGrabar) or die(mysqli_error($mysqli));
    NotificacionSolicitud($mysqli,$_POST['IDSolicitudRechazar'],'Rechazada', NULL);
    mysqli_close($mysqli);
    exit;

/******************************************************************************************************************************************
Grabar Revision y apropiacion.
*******************************************************************************************************************************************/
}elseif ($_POST['TipoGrabar'] == 'GrabarFirmaResponsable' and $_POST['TipoModificar'] == md5('JorGrabarFirmaResponsable' . date('d')) and $_POST['IDRevision']){
    $QueriGrabar = "UPDATE ".$PrefBD."solicitudes.disabonificaciones
            SET Revision='".$_SESSION['Usuario']."',
                ValorHora='".intval($_POST['ValorHora'])."', 
                ValorTotal='".intval($_POST['ValorTotal'])."', 
                FRevision=SYSDATE(),
                ObsRevision='".addslashes($_POST['ObsRevision'])."'
            WHERE IDBonificacion=" . intval($_POST['IDRevision']) . "
            LIMIT 1";
    $ResultGrabar = $mysqli->query($QueriGrabar) or die(mysqli_error($mysqli));

    $idBonificacion = intval($_POST['IDRevision']);
    $valorHora = intval($_POST['ValorHora']);
    $QueriUpdateDetalle = "
        UPDATE ".$PrefBD."solicitudes.disabonificacionesdetalle
        SET ValorTotal = TotalHoras * " . $valorHora . "
        WHERE IDBonificacion = " . $idBonificacion . "
          AND Borrada = 0";
    $ResultUpdateDetalle = $mysqli->query($QueriUpdateDetalle) or die(mysqli_error($mysqli));

    $QueriGrabar = "INSERT INTO ".$PrefBD."solicitudes.eventos(usuario,Modulo,Tipo,Observaciones,Fecha,IP)
                    VALUES
                    ('".$_SESSION['Usuario']."','DISA BONIFICACIONES','SOLICITUD APROBADA','IDSolicitud=".$_POST['IDRevision']."',SYSDATE(),'".$_SESSION['IPAcceso']."')";
    $ResultGrabar = $mysqli->query($QueriGrabar) or die(mysqli_error($mysqli));
    NotificacionSolicitud($mysqli,$_POST['IDRevision'],'Aprobada', NULL);
    mysqli_close($mysqli);
    exit;

/******************************************************************************************************************************************
Grabar Cierre de la Solicitud
*******************************************************************************************************************************************/
}elseif ($_POST['TipoGrabar'] == 'GrabarCierreSolicitud' and $_POST['TipoModificar'] == md5('JorGrabarCierreSolicitud' . date('d')) and $_POST['IDSolicitudFinaliza']){
    $Retorno = "Hecho";
    $QueriGrabar = "UPDATE ".$PrefBD."solicitudes.disabonificaciones
            SET Finaliza='".$_SESSION['Usuario'] . "',
                FFinaliza=SYSDATE(),
                ObsFinaliza='" .addslashes($_POST['ObsFinalizaSolicitud']). "'
            WHERE IDBonificacion=" . intval($_POST['IDSolicitudFinaliza']) . "
            LIMIT 1";
    $ResultGrabar = $mysqli->query($QueriGrabar) or die(mysqli_error($mysqli));
    $QueriGrabar = "INSERT INTO ".$PrefBD."solicitudes.eventos(usuario,Modulo,Tipo,Observaciones,Fecha,IP)
                    VALUES
                    ('".$_SESSION['Usuario']."','DISA BONIFICACIONES','FINALIZAR SOLICITUD','IDSolicitud=".$_POST['IDSolicitudFinaliza']."',SYSDATE(),'".$_SESSION['IPAcceso']."')";
    $ResultGrabar = $mysqli->query($QueriGrabar) or die(mysqli_error($mysqli));
    NotificacionSolicitud($mysqli,$_POST['IDSolicitudFinaliza'],'Finalizada', NULL);
    mysqli_close($mysqli);
    echo $Retorno . $_POST['IDSolicitudFinaliza'];
    exit;

/**********************************************************************************************************
Reversar Autorizacion
***********************************************************************************************************/
}elseif($_POST['TipoGrabar']=='ReversarAutoriza'  and $_POST['TipoModificar']==md5('JorReversarAutoriza'.date('d')) and $_POST['IDSolicitud']){
    $Queri = "UPDATE solicitudes.disabonificaciones
                SET FAutoriza=NULL, ObsAutoriza='', Autoriza='', Rechazada=0, FFinaliza=NULL, ObsFinaliza=''
                WHERE IDBonificacion=".$_POST['IDSolicitud']."
                LIMIT 1";
    $Result = $mysqli->query($Queri) or die(mysqli_error($mysqli));

    $mensajeDetalle = intval($_POST['Rechazada']) == 1 ? "REVERSAR RECHAZAR" : 'REVERSAR AUTORIZACION';

    $QueriGrabar = "INSERT INTO ".$PrefBD."solicitudes.eventos(usuario,Modulo,Tipo,Observaciones,Fecha,IP)
                    VALUES 
                    ('".$_SESSION['Usuario']."','DISA BONIFICACIONES','".$mensajeDetalle."','IDSolicitud=".$_POST['IDSolicitud']."',SYSDATE(),'".$_SESSION['IPAcceso']."')";
    $ResultGrabar = $mysqli->query($QueriGrabar) or die(mysqli_error($mysqli));
	mysqli_close($mysqli);
	exit;

/**********************************************************************************************************
Reversar Revision y Aprobacion
***********************************************************************************************************/
}elseif($_POST['TipoGrabar']=='ReversarRevision'  and $_POST['TipoModificar']==md5('JorReversarAutoriza'.date('d')) and $_POST['IDSolicitud']){
    $Queri = "UPDATE solicitudes.disabonificaciones
                SET FRevision=NULL, ObsRevision='', Revision='', Rechazada=0, FFinaliza=NULL, ObsFinaliza='',  ValorHora=nULl, 	ValorTotal=NULl
                WHERE IDBonificacion=".$_POST['IDSolicitud']."
                LIMIT 1";
    $Result = $mysqli->query($Queri) or die(mysqli_error($mysqli));
    $QueriGrabar = "INSERT INTO ".$PrefBD."solicitudes.eventos(usuario,Modulo,Tipo,Observaciones,Fecha,IP)
                    VALUES
                    ('".$_SESSION['Usuario']."','DISA BONIFICACIONES','REVERSAR REVISION Y APROBACION','IDSolicitud=".$_POST['IDSolicitud']."',SYSDATE(),'".$_SESSION['IPAcceso']."')";
    $ResultGrabar = $mysqli->query($QueriGrabar) or die(mysqli_error($mysqli));
	mysqli_close($mysqli);
	exit;
/**********************************************************************************************************
Cargar un archivo a sharepoint
***********************************************************************************************************/
}elseif($_GET['TipoModificar']==md5('JorSolicitarToken'.date('d')) and $_POST['IDSolicitud']){
    // 1. Decodificar el arreglo de archivos que viene de JS
    $archivosSubidos = json_decode($_POST['arrayFiles'], true);
    
    // Obtener el token (se hace una sola vez para todos los archivos)
    $token = obtenerTokenAccesoMS($clientId, $clientSecret, $tenantId, $mysqli);
    if($token && is_array($archivosSubidos)){
        $detallesArchivos = array(); // Arreglo para guardar los IDs y Nombres generados
        foreach ($archivosSubidos as $file) {
            $nombreOriginal = $file['NombreArchivoOrg'];
            $tamanio = $file['Tamanio']; // Ahora lo tomamos del objeto, no de la sesión
            $idSolicitud = $_POST['IDSolicitud'];
            $usuario = $_SESSION['Usuario'];

            // Escapar strings para evitar errores de SQL
            $nombreEscapado = mysqli_real_escape_string($mysqli, $nombreOriginal);

            // 2. Insertar cada archivo
            $QueriGrabar = "INSERT INTO solicitudes.disaarchivos(Aplicacion, TipoRegistro, IDReferencia, Nombre, Tamanio, Usuario, Fecha)
                            VALUES('DISA BONIFICACIONES', 'Bonificacion', '$idSolicitud', '$nombreEscapado', '$tamanio', '$usuario', SYSDATE())";
            
            $ResultGrabar = $mysqli->query($QueriGrabar) or die(mysqli_error($mysqli));
            
            $idGenerado = $mysqli->insert_id;
            $nombreDestino = $idGenerado . "_" . $nombreOriginal;

            // 3. Guardar información en el arreglo de respuesta
            $detallesArchivos[] = array(
                'IDArchivo' => $idGenerado,
                'NombreArchivoOrg' => $nombreOriginal,
                'NombreArchivoDest' => $nombreDestino
            );
        }

        // 4. Devolver la respuesta final con los arreglos
        echo json_encode(array(
            'access_token' => $token,
            'driveId' => $driveId,
            'archivos' => $detallesArchivos // Esto contiene todos los IDs y nombres nuevos
        ));

    }
    mysqli_close($mysqli);
    exit;

/**********************************************************************************************************
Obtener la URL del Archivo
***********************************************************************************************************/
}elseif($_GET['TipoModificar']==md5('JorActualizarFile_y_MetaData'.date('d')) and $_POST['FileID']){
    $token = obtenerTokenAccesoMS($clientId, $clientSecret, $tenantId, $mysqli);
    if($_POST['IDArchivo']){
        /*La URL para visualización de quienes tienen acceso se obtiene en la carga javascript*/
		$QueriGrabar = "UPDATE solicitudes.disaarchivos
                        SET FileID='".addslashes($_POST['FileID'])."',
                            URL='".addslashes($_POST['URL'])."'
                        WHERE IDArchivo='".$_POST['IDArchivo']."'
                        LIMIT 1";
        $ResultGrabar = $mysqli->query($QueriGrabar) or die(mysqli_error($mysqli));
        /*Garantizo que el usuario actual pueda consultarlo*/
        DarAccesoArchivoMS($token, $driveId, $_POST['FileID'], $_SESSION['EmailI']);
    }
    echo json_encode(array('EnlaceCompartido' => $_POST['URL']));
	mysqli_close($mysqli);
	exit;

/**********************************************************************************************************
Obtener Acceso a un Archivo
***********************************************************************************************************/
}elseif($_POST['TipoGrabar']=='ObtenerAccesoArchivo'  and $_POST['TipoModificar']==md5('JorObtenerAccesoArchivo'.date('d')) and $_POST['IDArchivo']){
    $Queri = "SELECT FileID
            FROM solicitudes.disaarchivos
            WHERE IDArchivo='".$_POST['IDArchivo']."'
            LIMIT 1";
    $Result = $mysqli->query($Queri) or die(mysqli_error($mysqli));
    if($Row=$Result->fetch_assoc()){
        $token = obtenerTokenAccesoMS($clientId, $clientSecret, $tenantId, $mysqli);
        echo DarAccesoArchivoMS($token, $driveId, $Row['FileID'], $_SESSION['EmailI']);
    }
	mysqli_close($mysqli);
	exit;
/**********************************************************************************************************
BorrarArchivo
***********************************************************************************************************/
}elseif($_POST['TipoGrabar']=='BorrarArchivo'  and $_POST['TipoModificar']==md5('JorBorrarArchivo'.date('d')) and $_POST['IDArchivo']){
    $Queri = "UPDATE solicitudes.disaarchivos
                SET Borrada=1
                WHERE IDArchivo=".$_POST['IDArchivo']."
                LIMIT 1";
    $Result = $mysqli->query($Queri) or die(mysqli_error($mysqli));
    $QueriGrabar = "INSERT INTO ".$PrefBD."solicitudes.eventos(usuario,Modulo,Tipo,Observaciones,Fecha,IP)
                    VALUES
                    ('".$_SESSION['Usuario']."','DISA BONIFICACIONES','BORRAR ARCHIVO','IDArchivo=".$_POST['IDArchivo']."',SYSDATE(),'".$_SESSION['IPAcceso']."')";
    $ResultGrabar = $mysqli->query($QueriGrabar) or die(mysqli_error($mysqli));
	mysqli_close($mysqli);
	exit;
/******************************************************************************************************************************************
EnviarProgramacion
 *******************************************************************************************************************************************/
}elseif ($_POST['TipoGrabar'] == 'EnviarProgramacion' and $_POST['TipoModificar'] == md5('JorEnviarProgramacion' . date('d'))) {
    // Definición de Fechas
    $f1 = $_POST['Fecha1Programacion'] ?: $_POST['Fecha2Programacion'];
    $f2 = $_POST['Fecha2Programacion'] ?: $_POST['Fecha1Programacion'];

    // QUERY ACUMULADO: Agrupamos por docente y sumamos horas y valores
    $QueriSol="SELECT 
                Sol.DocDocente As CedulaDocente,
                CONCAT(E.Nom,' ',E.Apellido1,' ',E.Apellido2) As NomDocente,
                S.NomSucursal,
                Sol.Sucursal,
                COUNT(Sol.IDBonificacion) as TotalRegistros,
                SUM(Sol.TotalHoras) as TotalHorasAcum,
                SUM(Sol.ValorTotal) as ValorTotalAcum,
                GROUP_CONCAT(DISTINCT Sol.Observacion SEPARATOR ' | ') AS TodasActividades
            FROM ".$PrefBD."solicitudes.disabonificaciones Sol
            LEFT JOIN ".$PrefBD."recursos.emplea E ON Sol.DocDocente=E.Nit_CCE
            LEFT JOIN ".$PrefBD."novasoft.sucursal S ON Sol.Sucursal=S.Sucursal
            WHERE Sol.Borrada=0 
            AND Sol.FAutoriza > 0 
            AND Sol.FRevision > 0 
            AND DATE(Sol.Fecha) BETWEEN '".DarFechaSQL($f1)."' AND '".DarFechaSQL($f2)."'
            GROUP BY Sol.DocDocente, Sol.Sucursal
            ORDER BY NomDocente ASC";

    $ResultSol = $mysqli->query($QueriSol) or die(mysqli_error($mysqli));

    if(mysqli_num_rows($ResultSol) > 0){
        $Cuentas = "recursoshumanos@tuinstitucion.edu.co;asistentedisa@colegiosminutodedios.edu.co"; 
        $Subject = "Consolidado de Bonificaciones Docentes - (" . $f1 . ")";
        $Servicio = 'Office';

        $Mensaje = '
        <div style="font-family: \'Segoe UI\', Arial, sans-serif; color: #334155; max-width: 750px; margin: auto; border: 1px solid #e2e8f0; border-radius: 12px; overflow: hidden;">
            
            <div style="background: #1e3a8a; padding: 30px; text-align: center;">
                <h1 style="color: #ffffff; margin: 0; font-size: 22px;">Consolidado para Programación de Pagos</h1>
                <p style="color: #bfdbfe; margin: 5px 0 0; font-size: 14px;">Módulo de Bonificaciones DISA</p>
            </div>

            <div style="padding: 25px; background-color: #ffffff;">
                <p style="font-size: 15px;">Se presenta el <b>resumen acumulado</b> de bonificaciones autorizadas para el periodo:</p>
                
                <div style="background: #f0fdf4; padding: 12px; border-radius: 8px; border: 1px solid #dcfce7; margin-bottom: 25px; display: inline-block;">
                    <span style="color: #166534; font-size: 13px;">📅 Período de Corte:</span> 
                    <strong style="color: #166534;">' . $f1 . ' al ' . $f2 . '</strong>
                </div>

                <div style="margin: 20px 0;">';

        while($RowSol = $ResultSol->fetch_assoc()){
            $TotalPagar = number_format($RowSol['ValorTotalAcum'], 0, ',', '.');
            
            $Mensaje .= '
            <div style="border: 1px solid #cbd5e1; border-radius: 10px; margin-bottom: 20px; background: #ffffff; overflow: hidden;">
                <div style="background: #f8fafc; padding: 12px 15px; border-bottom: 1px solid #cbd5e1;">
                    <table width="100%">
                        <tr>
                            <td style="font-size: 15px; font-weight: bold; color: #0f172a;">' . $RowSol['NomDocente'] . '</td>
                            <td align="right" style="font-size: 12px; color: #64748b;">CÉDULA: ' . $RowSol['CedulaDocente'] . '</td>
                        </tr>
                    </table>
                </div>
                
                <div style="padding: 15px;">
                    <table width="100%" style="font-size: 13px; color: #475569; border-collapse: collapse;">
                        <tr>
                            <td style="padding: 5px 0; color: #94a3b8; width: 110px; vertical-align: top;">Actividades:</td>
                            <td style="padding: 5px 0; color: #1e293b; font-weight: 400; font-style: italic;">' . $RowSol['TodasActividades'] . '</td>
                        </tr>
                        <tr>
                            <td style="padding: 5px 0; color: #94a3b8;">Sucursal:</td>
                            <td style="padding: 5px 0; color: #1e293b;">' . $RowSol['Sucursal'] . ' - ' . $RowSol['NomSucursal'] . '</td>
                        </tr>
                        <tr>
                            <td style="padding: 5px 0; color: #94a3b8;">Resumen:</td>
                            <td style="padding: 5px 0; color: #1e293b;"><b>' . $RowSol['TotalRegistros'] . '</b> registros procesados | <b>' . $RowSol['TotalHorasAcum'] . '</b> Horas Totales</td>
                        </tr>
                    </table>
                    
                    <div style="margin-top: 15px; padding: 12px; background: #f1f5f9; border-radius: 6px; text-align: right;">
                        <span style="font-size: 13px; color: #475569; margin-right: 15px;">VALOR TOTAL A PAGAR:</span>
                        <span style="font-size: 18px; color: #16a34a; font-weight: 800;">$' . $TotalPagar . '</span>
                    </div>
                </div>
            </div>';
        }

        $Mensaje .= '
                </div>

                <div style="margin-top: 30px; border-top: 2px solid #f1f5f9; padding-top: 20px;">
                    <p style="margin: 0; font-size: 14px; color: #475569;">Este resumen ha sido validado por las áreas de revisión y autoría.</p>
                    <p style="margin: 15px 0 0 0; font-size: 14px; color: #475569;">Cordialmente,</p>
                    <p style="margin: 2px 0; font-size: 16px; color: #1e3a8a; font-weight: bold;">DIRECCIÓN ADMINISTRATIVA</p>
                </div>
            </div>

            <div style="background-color: #f8fafc; padding: 15px; text-align: center; font-size: 11px; color: #94a3b8; border-top: 1px solid #e2e8f0;">
                Este correo es informativo. Por favor no responder a esta dirección.
            </div>
        </div>';

        EnviarCorreo($mysqli, $Cuentas, $Subject, $Mensaje, $Servicio, $CC, $CCo, $mFile);
    } else {
        echo "No hay registros autorizados para enviar en este rango de fechas.";
    }
    mysqli_close($mysqli);
    exit;

/******************************************************************************************************************************************
Reportes
 *******************************************************************************************************************************************/
}elseif ($_GET['TipoModificar'] == 'EnviarReportes' and $_GET['TipoGrabar'] == md5('JorEnviarReportes' . date('d'))) {
    set_time_limit(0);
    ini_set('memory_limit', '-1');

    if ($_GET['TipoReporte'] == 'TodosLosRegistros') {

        // Filtro de seguridad según permisos
        if ($PuedeAdministrar or $PuedeCrear or $PuedeConsultar) {
            $Filtrico = " WHERE Sol.IDBonificacion ";
        } else {
            // Ajustado a las columnas de tu tabla: DocDocente, Autoriza, Finaliza
            $Filtrico = " WHERE '" . $_SESSION['Usuario'] . "' IN(Sol.DocDocente, Sol.Autoriza, Sol.Finaliza) ";
        }

        // // Filtro de Fechas Optimizado (Sin LEFT para usar índices)
        if ($_GET['Fecha1'] or $_GET['Fecha2']) {
            $f1 = $_GET['Fecha1'] ?: $_GET['Fecha2'];
            $f2 = $_GET['Fecha2'] ?: $_GET['Fecha1'];
            $Filtrico .= " AND Sol.Fecha BETWEEN '" . DarFechaSQL($f1) . "' AND '" . DarFechaSQL($f2) . "' ";
        }

        // // Filtro de Estado
        if ($_GET['FiltroEstadoReporte']) {
            $Filtrico .= " AND IF(Sol.Rechazada=1,'Rechazada',IF(Sol.FFinaliza IS NOT NULL AND Sol.FFinaliza > 0,'Finalizada',IF(Sol.FAutoriza IS NOT NULL AND Sol.FAutoriza > 0,'En Proceso-Autorizada','Recibida')))='" . $_GET['FiltroEstadoReporte'] . "' ";
        }

        // // Filtro de Sucursal
        if ($_GET['FiltroSucursalReporte']) {
            $Filtrico .= " AND FIND_IN_SET(Sol.Sucursal,'" . $_GET['FiltroSucursalReporte'] . "')";
        }

        // QUERY ADAPTADO A TU ESTRUCTURA
       $Queri = "SELECT 
            Sol.IDBonificacion,                                                       -- Col 1
            IFNULL(DATE_FORMAT(Sol.FSolicitud, '%d/%m/%Y'), '') AS FSolicitud,         -- Col 2 -> Fecha como Texto directo
            Sol.DocDocente,                                                           -- Col 3
            CONCAT(E.Nom, ' ', E.Apellido1, ' ', E.Apellido2) AS NomSolicita,         -- Col 4
            Sol.Sucursal,                                                             -- Col 5
            S.NomSucursal,                                                            -- Col 6
            Sol.TotalHoras,                                                           -- Col 7
            Sol.ValorHora,                                                            -- Col 8
            Sol.ValorTotal,                                                           -- Col 9
            IF(Sol.Rechazada = 1, 'Rechazada', IF(Sol.FFinaliza > 0, 'Finalizada', IF(Sol.FAutoriza > 0, 'En Proceso-Autorizada', 'Recibida'))) AS Estado, -- Col 10
            CONCAT(EA.Nom, ' ', EA.Apellido1) AS NomAutoriza,                         -- Col 11
            IFNULL(DATE_FORMAT(Sol.FAutoriza, '%d/%m/%Y'), '') AS FAutoriza,           -- Col 12 -> Fecha como Texto directo
            Sol.ObsAutoriza,                                                          -- Col 13
            CONCAT(ER.Nom, ' ', ER.Apellido1) AS NomRevisa,                           -- Col 14
            IFNULL(DATE_FORMAT(Sol.FRevision, '%d/%m/%Y'), '') AS FRevision,           -- Col 15 -> Fecha como Texto directo
            Sol.ObsRevision,                                                          -- Col 16
            UPPER(CONCAT(EF.Nom, ' ', EF.Apellido1, ' ', EF.Apellido2)) AS NomFinaliza, -- Col 17
            IFNULL(DATE_FORMAT(Sol.FFinaliza, '%d/%m/%Y'), '') AS FCierre,             -- Col 18 -> Fecha como Texto directo
            Sol.ObsFinaliza AS ObsCierre,                                             -- Col 19
            
            (
                SELECT GROUP_CONCAT(
                    CONCAT('Fecha: ', Det.Fecha, ' | Modo: ', Det.ModoTrabajo, ' | Horas: ', Det.TotalHoras, ' | Obs: ', IFNULL(Det.Observacion, 'Sin obs'))
                    SEPARATOR '\n'
                )
                FROM solicitudes.disabonificacionesdetalle Det
                WHERE Det.IDBonificacion = Sol.IDBonificacion AND Det.Borrada = 0
            ) AS CadenaEventos                                                        -- Col 20
            
        FROM " . $PrefBD . "solicitudes.disabonificaciones Sol
        LEFT JOIN " . $PrefBD . "recursos.emplea E ON Sol.DocDocente = E.Nit_CCE
        LEFT JOIN " . $PrefBD . "recursos.emplea EA ON Sol.Autoriza = EA.Nit_CCE
        LEFT JOIN " . $PrefBD . "recursos.emplea ER ON Sol.Revision = ER.Nit_CCE
        LEFT JOIN " . $PrefBD . "recursos.emplea EF ON Sol.Finaliza = EF.Nit_CCE
        LEFT JOIN " . $PrefBD . "novasoft.sucursal S ON Sol.Sucursal = S.sucursal
        " . $Filtrico . "
        AND Sol.Borrada = 0
        GROUP BY Sol.IDBonificacion
        ORDER BY Sol.IDBonificacion";

$Result = $mysqli->query($Queri) or die(mysqli_error($mysqli));

$Campos = "rows = prez.map(row => {
    return {
        IDBonificacion: row.IDBonificacion,                                                  // Col 1
        FSolicitud: row.FSolicitud,                                                          // Col 2 -> Pasa directo como String
        DocDocente: row.DocDocente,                                                          // Col 3
        NomSolicita: row.NomSolicita,                                                        // Col 4
        Sucursal: row.Sucursal,                                                              // Col 5
        NomSucursal: row.NomSucursal,                                                        // Col 6
        TotalHoras: parseFloat(row.TotalHoras) || 0,                                         // Col 7
        ValorHora: parseFloat(row.ValorHora) || 0,                                           // Col 8
        ValorTotal: parseFloat(row.ValorTotal) || 0,                                         // Col 9
        Estado: row.Estado,                                                                  // Col 10
        NomAutoriza: row.NomAutoriza,                                                        // Col 11
        FAutoriza: row.FAutoriza,                                                            // Col 12 -> Pasa directo como String
        ObsAutoriza: row.ObsAutoriza,                                                        // Col 13
        NomRevisa: row.NomRevisa,                                                            // Col 14
        FRevision: row.FRevision,                                                            // Col 15 -> Pasa directo como String
        ObsRevision: row.ObsRevision,                                                        // Col 16
        NomFinaliza: row.NomFinaliza,                                                        // Col 17
        FCierre: row.FCierre,                                                                // Col 18 -> Pasa directo como String
        ObsCierre: row.ObsCierre,                                                            // Col 19
        EventosDetalle: row.CadenaEventos ? row.CadenaEventos : 'Sin eventos registrados'     // Col 20
    };
});";

// Quitamos formatColumn de las fechas, ya que viajan formateadas como texto nativo desde la BD.
$Formato = "
            formatColumn(worksheet, 7, '#,##0.0');     // TotalHoras
            formatColumn(worksheet, 8, '$ #,##0');     // ValorHora
            formatColumn(worksheet, 9, '$ #,##0');     // ValorTotal
        ";

        $mArrayCampos = array(
            'Codigo' => 'Campos',
            'Campos' => $Campos,
            'Formato' => $Formato
        );

        echo "[" . json_encode($mArrayCampos, JSON_UNESCAPED_UNICODE);

        while ($Row = $Result->fetch_assoc()) {
            $Array = array();
            foreach ($Row as $Clave => $Valor) {
                // Limpieza de datos y formato de fechas para el JSON
                $Array[$Clave] = trim(strip_tags($Valor));
            }
            echo "," . json_encode($Array, JSON_UNESCAPED_UNICODE);
        }
        echo "]";
    }
    if ($_GET['TipoReporte'] == 'Acumulados') {

        // 1. Filtro de seguridad
        if ($PuedeAdministrar or $PuedeCrear or $PuedeConsultar) {
            $Filtrico = " WHERE Sol.Borrada = 0 ";
        } else {
            $Filtrico = " WHERE Sol.Borrada = 0 AND '" . $_SESSION['Usuario'] . "' IN(Sol.DocDocente, Sol.Autoriza, Sol.Finaliza) ";
        }

        // 2. Filtros de Fechas, Estado y Sucursal (Se mantienen igual)
        if ($_GET['Fecha1'] or $_GET['Fecha2']) {
            $f1 = $_GET['Fecha1'] ?: $_GET['Fecha2'];
            $f2 = $_GET['Fecha2'] ?: $_GET['Fecha1'];
            $Filtrico .= " AND Sol.Fecha BETWEEN '" . DarFechaSQL($f1) . "' AND '" . DarFechaSQL($f2) . "' ";
        }

        if ($_GET['FiltroEstadoReporte']) {
            $Filtrico .= " AND IF(Sol.Rechazada=1,'Rechazada',IF(Sol.FFinaliza > 0,'Finalizada',IF(Sol.FAutoriza > 0,'En Proceso-Autorizada','Recibida')))='" . $_GET['FiltroEstadoReporte'] . "' ";
        }

        if ($_GET['FiltroSucursalReporte']) {
            $Filtrico .= " AND FIND_IN_SET(Sol.Sucursal,'" . $_GET['FiltroSucursalReporte'] . "')";
        }

        // 3. QUERY MODIFICADO PARA ACUMULAR
        // Usamos SUM para TotalHoras y ValorTotal, y COUNT para saber cuántos registros se sumaron
        $Queri = "SELECT 
                Sol.DocDocente,
                CONCAT(E.Nom,' ',E.Apellido1,' ', E.Apellido2) As NomSolicita, 
                Sol.Sucursal,
                S.NomSucursal, 
                
                -- NUEVO: Cuenta todos los sub-registros asociados que no estén borrados
                (
                    SELECT COUNT(*) 
                    FROM " . $PrefBD . "solicitudes.disabonificacionesdetalle Det
                    INNER JOIN " . $PrefBD . "solicitudes.disabonificaciones SolDet 
                        ON Det.IDBonificacion = SolDet.IDBonificacion
                    WHERE SolDet.DocDocente = Sol.DocDocente 
                      AND Det.Borrada = 0 
                      AND SolDet.Borrada = 0
                ) as CantidadRegistros,
                
                SUM(Sol.TotalHoras) as TotalHoras,
                SUM(Sol.ValorTotal) as ValorTotal,
                'REPORTE ACUMULADO' as Observacion

            FROM " . $PrefBD . "solicitudes.disabonificaciones Sol
            LEFT JOIN " . $PrefBD . "recursos.emplea E ON Sol.DocDocente = E.Nit_CCE
            LEFT JOIN " . $PrefBD . "novasoft.sucursal S ON Sol.Sucursal = S.sucursal
            " . $Filtrico . "
            AND Sol.Borrada = 0 -- Buenas prácticas: asegurar que solo sume solicitudes activas
            GROUP BY Sol.DocDocente
            ORDER BY NomSolicita ASC";


        $Result = $mysqli->query($Queri) or die(mysqli_error($mysqli));

        // 4. Mapeo para el Excel (Simplificado para el reporte acumulado)
        $Campos = "rows = prez.map(row => {
            return {
                Documento: row.DocDocente,
                Docente: row.NomSolicita,
                Sucursal: row.Sucursal,
                SucursalPrincipal: row.NomSucursal,
                NumRegistros: parseInt(row.CantidadRegistros) || 0,
                TotalHorasAcu: parseFloat(row.TotalHoras) || 0,
                ValorTotalAcu: parseFloat(row.ValorTotal) || 0,
                Detalle: row.Observacion,
                /* Aquí tomamos el valor numérico calculado en el SQL */
            };
        });";

        $Formato = "
            formatColumn(worksheet, 4, '#,##0');         // NumRegistros
            formatColumn(worksheet, 5, '#,##0');      // TotalHoras
            formatColumn(worksheet, 6, '$ #,##0.00');       // ValorTotal
        ";

        $mArrayCampos = array(
            'Codigo' => 'Campos',
            'Campos' => $Campos,
            'Formato' => $Formato
        );

        // 5. Salida de datos
        echo "[" . json_encode($mArrayCampos, JSON_UNESCAPED_UNICODE);

        while ($Row = $Result->fetch_assoc()) {
            $Array = array();
            foreach ($Row as $Clave => $Valor) {
                $Array[$Clave] = trim(strip_tags($Valor));
            }
            echo "," . json_encode($Array, JSON_UNESCAPED_UNICODE);
        }
        echo "]";
    }

    mysqli_close($mysqli);
    exit;
}elseif ($_POST['TipoGrabar'] == 'EliminarEvento' and $_POST['TipoModificar'] == md5('JorEliminarEvento' . date('d'))) {
    
    // Validar que IDEvento existe y es numérico
    if (!isset($_POST['IDEvento']) || !is_numeric($_POST['IDEvento'])) {
        echo json_encode(array('success' => false, 'message' => 'ID de evento inválido.'));
        mysqli_close($mysqli);
        exit;
    }
    
    // Validar que IDBonificacion existe y es numérico
    if (!isset($_POST['IDBonificacion']) || !is_numeric($_POST['IDBonificacion'])) {
        echo json_encode(array('success' => false, 'message' => 'ID de bonificación inválido.'));
        mysqli_close($mysqli);
        exit;
    }
    
    $IDEvento = intval($_POST['IDEvento']);
    $idBonificacion = intval($_POST['IDBonificacion']);
    
    // Preparar y ejecutar la consulta DELETE
    $QueriSol = "UPDATE " . $PrefBD . "solicitudes.disabonificacionesdetalle
                SET Borrada = 1
                WHERE IDBonificacionDetalle = " . $IDEvento . "
                LIMIT 1";


    if ($ResultSol = $mysqli->query($QueriSol)) {
        if ($mysqli->affected_rows > 0) {
            // Recalcular las horasTotales de la solicitud padre
            $QueriRecalcularHoras = "
            UPDATE ".$PrefBD."solicitudes.disabonificaciones Sol
            JOIN (
                SELECT IDBonificacion, 
                      IFNULL(SUM(TotalHoras), 0) AS SumaHoras
                FROM ".$PrefBD."solicitudes.disabonificacionesdetalle
                WHERE IDBonificacion = " . $idBonificacion . " 
                  AND Borrada = 0
                GROUP BY IDBonificacion
            ) Det ON Sol.IDBonificacion = Det.IDBonificacion
            SET Sol.TotalHoras = Det.SumaHoras
            WHERE Sol.IDBonificacion = " . $idBonificacion;
            
            if ($mysqli->query($QueriRecalcularHoras)) {
                echo json_encode(array('success' => true, 'message' => 'Evento eliminado correctamente.'));
            } else {
                echo json_encode(array('success' => false, 'message' => 'Error al recalcular: ' . mysqli_error($mysqli)));
            }
        } else {
            echo json_encode(array('success' => false, 'message' => 'No se encontró el evento para eliminar.'));
        }
    } else {
        echo json_encode(array('success' => false, 'message' => 'Error al eliminar: ' . mysqli_error($mysqli)));
    }

    // INSETAR EL EVENTO DE ELIMINACION
    $QueriGrabar = "INSERT INTO ".$PrefBD."solicitudes.eventos(usuario,Modulo,Tipo,Observaciones,Fecha,IP)
        VALUES
        ('".$_SESSION['Usuario']."','DISA BONIFICACIONES','ELIMINAR DETALLE','IDBonificacionDetalle=".$IDEvento."',SYSDATE(),'".$_SESSION['IPAcceso']."')";
    $ResultGrabar = $mysqli->query($QueriGrabar) or die(mysqli_error($mysqli));

    mysqli_close($mysqli);
    exit;
}
/******************************************************************************************************************************************
 Ver la fecha mas bonita en las tablas
 *******************************************************************************************************************************************/
function FormatearFecha($fecha) {
    if (!$fecha || $fecha == '0000-00-00') return "Sin fecha";

    $meses = [
        "01" => "enero", "02" => "febrero", "03" => "marzo", 
        "04" => "abril", "05" => "mayo", "06" => "junio",
        "07" => "julio", "08" => "agosto", "09" => "septiembre", 
        "10" => "octubre", "11" => "noviembre", "12" => "diciembre"
    ];

    // 1. Convertimos la fecha a un timestamp
    $timestamp = strtotime($fecha);
    
    // 2. Extraemos las partes
    $dia = date("d", $timestamp);
    $mes = date("m", $timestamp);
    $anio = date("Y", $timestamp);

    // 3. Retornamos el string formateado
    return (int)$dia . " de " . $meses[$mes] . " " . $anio;
}
/******************************************************************************************************************************************
 Ver los numeros de documento con separadores de cientos
 *******************************************************************************************************************************************/
function FormatearDocumento($documento) {
    $soloNumeros = preg_replace('/[^0-9]/', '', $documento);
    return number_format((float)$soloNumeros, 0, '', '.');
}
/******************************************************************************************************************************************
 Ver la hora en formato 12 horas
 *******************************************************************************************************************************************/
function FormatearHora($hora) {
    if (empty($hora)) return "";
    return date("g:i a", strtotime($hora));
}



?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1">
<meta name="mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="black">
<title>DISA - BONIFICAICÓN DOCENTE</title>

<!-- stilos -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&display=swap" rel="stylesheet">

<!-- librerias -->
<link rel="stylesheet" href="../librerias/jquery/jquery-ui.css">
<script src="../librerias/jquery/jquery-1.10.2.js"></script>
<script src="../librerias/jquery/jquery-ui.js"></script>
<link rel="stylesheet" href="../librerias/bootstrap-3.3.7-dist/css/bootstrap.min.css">
<script src="../librerias/bootstrap-3.3.7-dist/js/bootstrap.min.js"></script>
<script src="https://cdn.sheetjs.com/xlsx-latest/package/dist/xlsx.full.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

<!-- boxIcons -->
<script src="https://unpkg.com/boxicons@2.1.4/dist/boxicons.js"></script>

<!-- alert -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- animaciones -->
 <script src="https://cdn.jsdelivr.net/npm/gsap@3.15/dist/gsap.min.js"></script>

<!-- scripts locales -->
<script src="../funciones.js"></script>
<style>

* {
    font-family: 'Nunito', sans-serif;
  }

html {
	background: linear-gradient(104.19deg, #05437A 0%, #FFF4D9 0.01%, #CAE6FE 89.91%, #CAE6FE 89.91%, #CAE6FE 89.91%);
	}
body {
	background: linear-gradient(104.19deg, #05437A 0%, #FFF4D9 0.01%, #CAE6FE 89.91%, #CAE6FE 89.91%, #CAE6FE 89.91%);
	}
.container {
    background: linear-gradient(104.19deg, #05437A 0%, #FFF4D9 0.01%, #CAE6FE 89.91%, #CAE6FE 89.91%, #CAE6FE 89.91%);
    width:100%;
	}

.boton-estyle-in {
    border-radius: 15px!important;
    color: white;
    background-color: #003f9e;
}

.myAlert-top{
    position: fixed;
    top: 5px;
/*    bottom: 200px;*/
    left:2%;
    width: 96%;
}
.fixed{
	height:200px;
	overflow:hidden;
	background:lightblue;
}
.scrollit{
	height:300px;
	overflow-y:scroll;
}

.ui-autocomplete{
	z-index:2147483647;
}
.btn-file {
  position: relative;
  overflow: hidden;
  }
.btn-file input[type=file] {
    position: absolute;
    top: 0;
    right: 0;
    min-width: 100%;
    min-height: 100%;
    font-size: 100px;
    text-align: right;
    filter: alpha(opacity=0);
    opacity: 0;
    outline: none;
    background: white;
    cursor: inherit;
    display: block;
}
.tableFixHead          { overflow: auto; height: 90vh; margin:25px 0;}
.tableFixHead thead th { position: sticky; top: 0; z-index: 1; }

/* Just common table stuff. Really. */
table  { border-collapse: collapse; width: 100%; }
th, td { padding: 8px 16px; }
th     { background:#eee; }
.label-xsmall {
	vertical-align: super;
	font-size: x-small;
	padding-bottom: 0;
	margin-bottom: 0 !important;
}

.botones-acomodar {
    display: flex;
    gap: 40px;
    justify-content: center;
    align-items: center;
    margin: 10px 0 0 0;
}

.filtros-style {
    margin: 10px 0 ;
}

.form-control{
	font-size:85%
}
/*  Custom CSS */
body{
	background: <?php echo $Color2;?>;
}
.navbar{
	/* background: //<?php //echo $Color1;?>; */
    background: linear-gradient(104.19deg, #05437A 0%, #FFF4D9 0.01%, #CAE6FE 89.91%, #CAE6FE 89.91%, #CAE6FE 89.91%);
    
}
.navbar-brand{
	color: #003f9e!important;
    font-weight: bold;
    /* color: <?php //echo $Color5;?> !important; */    
}
.btn-info{
	background: <?php echo $Color1;?>;
	border-color: <?php echo $Color1;?>;
	color: <?php echo $Color3;?> !important;
}
.btn-info:hover{
	background: <?php echo $Color3;?> !important;
	border-color: <?php echo $Color1;?>;
	color: <?php echo $Color1;?> !important;
}
.form-control{
	background: <?php echo $Color2;?>;
	color: <?php echo $Color4;?>;
}
.form-control::placeholder{
	color: <?php echo $Color1;?>;
}
.alert-danger{
	background: linear-gradient(135deg, #fffcfc 0%, #ffecee 100%);
	border: 1px solid #f5c2c7;
	border-radius: 6px;
	padding: 16px 20px;
	color: #842029;
	font-weight: 500;
	box-shadow: 0 2px 4px rgba(0, 0, 0, 0.08);
	letter-spacing: 0.3px;
}
.modal-header{
	background: #245DDA;
  background: linear-gradient(272deg,rgba(36, 93, 218, 1) 0%, rgba(30, 59, 114, 1) 63%);
	color: #fff;
}
.close{
	opacity: 1;
} 
.close span{
	color: <?php echo $Color3;?>;
}
.label-xsmall{
	color: <?php echo $Color1;?>;
}
thead>tr>th{
	background: <?php echo $Color1;?>;
	color: <?php echo $Color3;?>;
	text-transform: full-width;
}
.table-bordered>tbody>tr>td, .table-bordered>tbody>tr>th, .table-bordered>tfoot>tr>td, .table-bordered>tfoot>tr>th, .table-bordered>thead>tr>td, .table-bordered>thead>tr>th{
	border: 1px solid #d9edf7;
}
.table-striped>tbody>tr:hover{
	background: #FDF4D1 !important;
}
.progress-bar {
    width: 100%;
    background-color: #f1f1f1;
    border: 1px solid #ccc;
    height: 30px;
}
.progress {
    width: 0;
    height: 100%;
    background-color: #4CAF50;
}
.form-group {
    margin-bottom: 10px; /* Reduce el espacio entre los campos */
}
.form-control {
    height: 30px; /* Reduce el alto de los campos de entrada */
    padding: 5px 10px; /* Ajusta el padding para que sea más pequeño */
}
#qrcode {
    margin-top: 10px;
}

/* clases Retetidas para el proyecto */
/* alerta mejorada */
.myAlert_top {
    /* Posicionamiento */
    position: fixed;
    top: 20px;
    right: 20px;
    z-index: 10000;

    /* Dimensiones y Diseño */
    width: 320px;
    min-height: 80px;
    padding: 16px;
    display: flex;
    align-items: center;
    
    /* Fondo con tu gradiente y efectos visuales */
    background: linear-gradient(135deg, rgba(42, 123, 155, 0.95) 0%, rgba(87, 199, 133, 0.95) 100%);
    color: white;
    font-family: system-ui, -apple-system, sans-serif;
    border-radius: 12px;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
    border: 1px solid rgba(255, 255, 255, 0.2);
    backdrop-filter: blur(8px); /* Efecto de desenfoque detrás */

    /* Animaciones */
    animation: slideInRight 0.5s cubic-bezier(0.18, 0.89, 0.32, 1.28) forwards;
}

/* Keyframes para la entrada suave */
@keyframes slideInRight {
    from {
        opacity: 0;
        transform: translateX(100%) scale(0.9);
    }
    to {
        opacity: 1;
        transform: translateX(0) scale(1);
    }
}

/* Opcional: Clase para cuando la quieras cerrar */
.myAlert_top.hide {
    animation: slideOutRight 0.4s ease forwards;
}

@keyframes slideOutRight {
    from { opacity: 1; transform: translateX(0); }
    to { opacity: 0; transform: translateX(120%); }
}

.titleModal{
    color: #fff;
}
.bottonBase{
    width: 120px;
    height: 40px;
    border: none;
    border-radius: 4px; /* Recomendado para botones modernos */
    cursor: pointer;
    transition: filter 0.3s ease; /* Transición suave */
}
.bottonConfirmacion{
    background: linear-gradient(128deg, rgba(13, 67, 121, 1) 0%, rgba(97, 132, 166, 1) 77%);
    color: #fff;
    &:hover {
        filter: brightness(1.2); /* Aumenta el brillo un 20% */
        color:#fff;
    }
}
.bottonCancelacion{
    background: linear-gradient(128deg,rgba(253, 201, 24, 1) 0%, rgb(251, 232, 162) 77%);
    &:hover {
        filter: brightness(1.1); /* Aumenta el brillo un 20% */
    }
}

/* Estilos refinados para el modal de eventos */
.form-modal {
    padding: 25px;
    font-family: 'Segoe UI', Roboto, sans-serif;
}

.headder__documentos {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-bottom: 20px;
    border-bottom: 2px solid #f1f5f9;
    margin-bottom: 20px;
}

.body__documentos {
    margin-top: 15px;
}

.descripcion__modal {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 10px;
}

.descripcion__modal p {
    font-weight: 700;
    color: #475569;
    font-size: 13px;
    letter-spacing: 0.5px;
}

.num__eventos {
    background-color: #dedede;
    color: white;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 500;
}

/* Contenedor de inputs mejorado */
.inputs__modal {
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    gap: 15px;
    margin-top: 12px;
    padding: 20px;
    border-radius: 12px;
    background-color: #ffffff;
    border: 1px solid #e2e8f0;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
    transition: transform 0.2s ease;
}

/* Diferenciación sutil entre filas par/impar en lugar de colores fuertes */
.inputs__bg1 { border-left: 4px solid #87b1e3; }
.inputs__bg2 { border-left: 4px solid #e3a387; }

.inputs__modal label {
    font-size: 12px;
    font-weight: 600;
    color: #64748b;
    margin-bottom: 5px;
    display: block;
}

.form-control {
    border: 1px solid #cbd5e1;
    border-radius: 6px;
    font-size: 14px;
    transition: border-color 0.2s;
}

.form-control:focus {
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

.descripcion__evento {
    grid-column: span 5;
}

/* Botón Agregar mejorado */
.agregar__otro__evento {
    border: 2px dashed #cbd5e1;
    padding: 12px;
    border-radius: 8px;
    margin-top: 20px;
    text-align: center;
    width: 100%;
    background-color: #f8fafc;
    color: #64748b;
    font-weight: 600;
    transition: all 0.3s ease;
    cursor: pointer;
}

.agregar__otro__evento:hover {
    background-color: #eff6ff;
    border-color: #3b82f6;
    color: #3b82f6;
}

/* Footer de totales */
.total__horasAcumuladas {
    margin-top: 25px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    background-color: #f1f5f9;
    border-radius: 8px;
    padding: 5px 15px;
}

.total__horasAcumuladas p:last-child {
    font-size: 18px;
    font-weight: 800;
    color: #1e293b;
}

/* Iconos de eliminar */
.contenedor__iconos {
    display: flex;
    justify-content: flex-end;
    align-items: center;
    grid-column: span 5;
    border-top: 1px solid #f1f5f9;
    padding-top: 10px;
}

.contenedor__iconos div {
    width: 32px;
    height: 32px;
    border-radius: 6px;
    background-color: #fee2e2;
    display: flex;
    justify-content: center;
    align-items: center;
    cursor: pointer;
    transition: all 0.2s ease;
}

.contenedor__iconos div:hover {
    background-color: #ef4444;
}

.contenedor__iconos div:hover svg {
    fill: white;
}



/* Estilos del ver solicitud o la bonificacion */
.container__detalles{
    padding-top:0;
    padding-bottom:0;
}   

.subContainerGrid__detalles{
    display:grid;
    grid-template-columns: 3fr 1fr;
    gap:10px;
    background-color: #F1F5F9;
    padding:10px;
}
.contentDataUser{
    background-color: #FFFFFF;
    border-radius:10px;
}

.contenedorizquierdo__detalles{
    border-radius:10px;
}

.head__detalles {
    display: flex;
    flex-direction: column;
    gap: 15px;
    padding: 20px 25px;
    background: #EBE9FE;
    background: linear-gradient(272deg, rgba(235, 233, 254, 1) 0%, rgba(220, 234, 254, 1) 63%);
    box-shadow: 0 4px 15px -3px rgba(0, 0, 0, 0.07);
    border-radius: 12px 12px 0 0;
    border-bottom: 2px solid rgba(5, 67, 122, 0.05);
}

.head__top-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.badge-cargo {
    background: rgba(5, 67, 122, 0.1);
    color: #05437A;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.idHead__detalles {
    p {
        margin: 0;
        background-color: #F8F8FF; /* Un poco más sólido para legibilidad */
        padding: 4px 10px;
        min-width: 60px;
        text-align: center;
        color: #515F72;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        box-shadow: 0 2px 4px rgba(163, 128, 13, 0.2);
        span {
            font-weight: 800;
        }
    }
}

.head__main-info {
    .title__detalles {
        margin: 0;
        color: #05437A;
        font-size: 22px;
        font-weight: 800;
        line-height: 1.2;
    }

    .subtitle__detalles {
        display: flex;
        align-items: center;
        gap: 5px;
        margin-top: 4px;
        color: rgba(5, 67, 122, 0.7);
        font-size: 13px;
    }
}


.subContentInfo__detalles{
    padding:0 0 20px 0;
    margin:20px 20px 10px 20px;
    gap:10px;
}
.InfoBasica__detalles{
  width: 100%;
  display:flex;
  gap:10px;
}
.numeroEventos__detalles{
  margin-top: 20px;
  /* display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 10px; */
}
.container__card__detalles{
    margin-bottom: 10px;
}

.cardEventoHead__detalles{
   width: 100%;
   height: 50px;
   background: #4F8EFF;
   background: linear-gradient(272deg, rgba(79, 142, 255, 1) 0%, rgba(56, 117, 244, 1) 100%);  
   display: flex;
   justify-content: space-between;
   align-items: center;
   color: #fff;
   padding: 0 15px;
   border-radius: 10px 10px 0 0;  
   cursor: pointer;
}
.cardEventoRounded{
    border-radius: 10px 10px 10px 10px;
}
.iconEvento__detalles{
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 5px;
    
    span {
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 2px;
        border-radius: 8px;
        font-weight: 800; 
    }
}
.calendarIcon__detalles{
    padding: 4px;
    border-radius: 6px;
    background-color: #6097F6;
    width: 30px;
    height: 30px;
}
.textoEvento__detalles{
    display:flex;    
    gap:10px;
    align-items: center;
    div{
      display: flex;
      justify-content: center;
      align-items: center;
       p{
        margin-top:10px;
        padding:4px 10px;
        background-color: #6097F6;
        border-radius: 5px 6px;
      }                                      
   } 
}
.inconHeadDelete__detalles{
    display: flex;
    justify-content: center;
    align-items: center;
    width: 30px;
    height: 30px;
    border-radius: 6px;
    background-color: #6097F6;
    color: white;
    transition: all 0.2s ease;
    cursor: pointer;
}
.inconHeadDelete__detalles:hover{
    background-color: #EF4444;
}
/* detalles card */
.cardEventoBody__detalles{
    padding:10px;
    display:grid;
    grid-template-columns: 1fr 1fr;
    gap:20px;
    border: 1px solid #e3e3e3;
     box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1), 
            0 2px 4px -2px rgb(0 0 0 / 0.1);
    border-radius: 0 0  10px 10px;
}
.containercard__detalles{
    display:grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 10px;
  
}
.cardsbody__detalles{
    display:flex;
    gap: 30px;
    border-radius:10px;
    padding:5px 10px;
}
.cardEvento__01{
    background-color: #F8FAFC;
}
.cardEvento__02{
    background-color: #F0FDF4;
}
.cardEvento__03{
    background-color: #FFF7ED;
}
.cardEvento__04{
    background-color: #F5F3FF;
}
.iconDetalleEvento__detalles{

}
.textoCard__detalles{
    p{
        margin:0;
        color:#99A7BC;
    }
    span{
        color: #1E293B;
        font-weight: 700;
    }
}
.decription__detalles {
    width: 100%;
    background-color: #F8FAFC;
    border-radius: 8px;
    padding: 12px 16px; /* Espaciado interno uniforme */
    box-sizing: border-box;
}

/* Cambiamos a Flexbox para que la línea se adapte dinámicamente a la altura del texto sin romperse */
.cardsbody__detalles {
    display: flex;
    align-items: stretch; /* Hace que la línea mida exactamente lo mismo que el bloque de texto */
    gap: 14px; /* Separa de forma perfecta la línea del texto */
}

.lineaIzquierdaCard__detelles {
    width: 4px; /* Un grosor de 4px se ve mucho más elegante y sutil que 6px */
    background: #387FF4; /* El mismo tono de tu h4 para generar armonía visual */
    border-radius: 50px; /* Bordes completamente redondeados (estilo píldora) */
    flex-shrink: 0; /* Evita que la línea se deforme si el texto es muy pequeño */
}

.textoCard__detalles {
    display: flex;
    flex-direction: column;
    gap: 4px; /* Espacio controlado entre el título y el párrafo */
    
    h4 {
        font-weight: 700;
        color: #387FF4;
        margin: 0; /* Limpiamos márgenes por defecto */
    }
    
    p {
        color: #475569; /* Un tono gris oscuro/pizarra que cansa menos la vista que el negro */
        margin: 0;
        line-height: 1.4; /* Mejora la legibilidad del texto largo */
    }
}

.infoValores__detalles{
    display:flex;
    gap: 15px;
}
.infoBasicaCard__detalles{
    background-color: #ffffff;
    padding:10px;
    box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1), 
            0 2px 4px -2px rgb(0 0 0 / 0.1);
    border-radius:10px;
    display:flex;
    flex-direction: column;
    gap:5px;
  p{
    margin:0;
    font-size: 12px;
  }
  p:last-child{
    text-align:center;                                        
    color: #424242;
    font-weight: 700;
    font-size: 14px;
  }
}
.totalHoras__detalles{
  color: #1d68a8 !important;
}
.valorHora__detalles{
  color: #725DEE !important ;
}
.totalPago__detalles{
  color: #12B982 !important ;
}

.contentCards__detalles{
 min-width: 180px;
}
.infoCard__detalles{
    background-color: #ffffff;
    padding:10px;
    box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1), 
            0 2px 4px -2px rgb(0 0 0 / 0.1);
    border-radius:10px;
    margin-top:1rem;
    display:flex;
    gap: 8px;
}
.infoCard__text{
    padding-top: 10px;
    display: flex;
    justify-content: center;
    align-items: center;
    flex-direction: column;
}
.estadoDocument__detalles{
    margin:0;
    background-color: #F8F8FF;
    display:flex;
    gap: 5px;
    border-radius:10px;
}
.circleIconCard__detalles{
    width: 60px;
    height: 60px;
    border-radius:50%;
    background-color: #EAF0EC;
    display:flex;
    justify-content:center;
    align-items:center;

}
.infoTitleCard__detalles{
    margin: 0;
}
.infoNumber__detalles{
    text-align: center;
    font-size:20px;
    color: #05437A;
    font-weight: 700;
    margin: 0;
}
.listInfo__detalles{
    list-style-type: none;
}
.spanText__detalles{
    color: #7d7d7d;
    
}

.contenedorDerecho__detalles{
    background-color: #FFFFFF;
    padding:15px;
    border-radius:10px;
}
.contentDerecho__detalles{
    width: 100%;
    height: 100%;
    display:flex; 
    flex-direction: column;
    justify-content:space-between;
}

.infoContentDocumento__detalles{
    width: 100%;
    max-height: 260px;
    overflow-y: auto;
    scrollbar-gutter: stable;
}

.empty-state{
    display: flex;
    justify-content: center;
    align-items: center;
    flex-direction: column;
    gap: 1rem;
    width: 100%;
    height: 200px;
    p{
        text-align:center;
        color: #b1b1b1;
    }
}

.cardDocuent__detalles{
    border-bottom:1px solid #e3e3e3;
    padding: 5px;
    display:grid;
    gap:8px; 
    margin-bottom: 10px;
    grid-template-columns: 4fr 1fr;
    p{
        margin-bottom: 2px;
    } 
    p:nth-child(2) {
        background: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%);
        padding: 4px 10px;
        color: #1b5e20;
        font-size: 12px;
        font-weight: 600;
        border-radius: 6px;
        border-left: 3px solid #4caf50;
        letter-spacing: 0.3px;
        box-shadow: 0 2px 4px rgba(76, 175, 80, 0.15);
        display: inline-block;
    }
}

.iconDocumento__detalles {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 5px;

    span {
        background-color: #eaeaea;
        cursor: pointer;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 2px;
        border-radius: 8px;
        transition: background-color 0.3s ease; 
        &:hover {
            background-color: #cbd8fa;
        }
    }
}
.head__top-row{
    position:relative;                                     
}

.estadoDocument__detalles{
    position:absolute;
    top:62px;
    right:0;
    background-color: #fff;
    color: #009C1D;
    margin-bottom:1rem;
    padding: 8px 15px;
    display:flex;
    align-items:center;
    justify-content:center;
    label{
        margin:0;
        font-size:12px;
    }
    p{
        margin:0;
        font-size:11px;
    }
}



/* el componente de cargar archivos */
.contenedorFile__detalles{
    margin-top:50px;
}

:root {
    --primary-color: #05437A; /* Indigo tipo Tailwind */
    --primary-hover: #1863a4;
    --bg-light: #f9fafb;
    --border-color: #e5e7eb;
    --text-main: #111827;
    --text-muted: #6b7280;
}


/* Zona de Arrastre */
.drop-zone {
    position: relative;
    border: 2px dashed var(--border-color);
    border-radius: 10px;
    background-color: var(--bg-light);
    transition: all 0.3s ease;
    cursor: pointer;
    overflow: hidden;
}

.drop-zone:hover {
    border-color: var(--primary-color);
    background-color: #f5f3ff;
}

/* El input oculto cubre toda la zona para ser clickeable */
.drop-zone input[type="file"] {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    opacity: 0;
    cursor: pointer;
}

.drop-zone__content {
    padding: 30px 20px;
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
}

.drop-zone__icon {
    color: var(--primary-color);
    margin-bottom: 12px;
}

.drop-zone__text {
    font-size: 14px;
    color: var(--text-main);
    margin-bottom: 15px;
    line-height: 1.5;
}

.drop-zone__text span {
    display: block;
    color: var(--text-muted);
    font-size: 13px;
}

/* Botón estilizado */
.btn-select {
    background-color: white;
    color: var(--text-main);
    border: 1px solid var(--border-color);
    padding: 8px 16px;
    border-radius: 6px;
    font-weight: 500;
    font-size: 13px;
    transition: all 0.2s;
    box-shadow: 0 1px 2px rgba(0,0,0,0.05);
}

.drop-zone:hover .btn-select {
    border-color: var(--primary-color);
    color: var(--primary-color);
}

/* Textos de ayuda y alertas */
.file-help {
    font-size: 12px;
    color: var(--text-muted);
    margin-top: 12px;
    text-align: center;
}

.alert-message {
    background-color: #fffbeb;
    border-left: 4px solid #f59e0b;
    color: #92400e;
    padding: 10px;
    font-size: 13px;
    border-radius: 4px;
    margin-top: 15px;
}

/* Vista previa de imágenes */
.preview-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(80px, 1fr));
    gap: 10px;
    margin-top: 15px;
}

.preview-item {
    width: 80px;
    height: 80px;
    border-radius: 6px;
    object-fit: cover;
    border: 1px solid var(--border-color);
}
.contenedor__zone{
    width: 100%;
    display:flex;
    justify-content:center;
    margin-bottom:20px;
}
.bottonZone{
    color:
}
.bottonZone:hover{
    background-color: #e1e1e1;
}
.bottonZoneGreen{
    background-color: #66d797;
    color: #fff;
}.bottonZoneGreen:hover{
    background-color: #48be7b;
}


/* personal de control */

.footer__detalles{
  justify-content: space-around;  
}

.containerCards__Control {
    background-color: #ffffff; /* Un gris muy sutil de fondo hace que las tarjetas blancas resalten más */
    padding: 16px;
    border-radius: 12px;
    display: flex;
    gap: 16px; /* Más espacio entre tarjetas para que respiren */
    width: 100%;
    box-sizing: border-box;
}
.card__Control {
    background-color: #ffffff;
    display: flex;
    flex-direction: column;
    gap: 8px; /* Espaciado interno controlado entre bloques */
    width: 100%;
    border: 1px solid #E2E8F0; /* Un borde sutil define mejor la tarjeta que solo la sombra */
    transition: transform 0.2s ease, box-shadow 0.2s ease;
    
    /* Estilo para el <p> intermedio (Coordinador colegio) */
    > p {
        margin: 0;
        font-size: 0.8rem;
        color: #64748B; /* Gris slate para el rol/cargo, menos jerarquía que el título */
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-weight: 500;
    }
} 
.headCard__Contro {
    display: flex; 
    justify-content: space-between;
    align-items: center;
    border-bottom: 1px dashed #E2E8F0; /* Línea divisoria sutil */
    padding-bottom: 6px;

    label {
        font-size: 1.2rem;
        font-weight: 700;
        color: #1E293B; /* Azul oscuro/pizarra para el título principal */
    }

    span {
        font-size: 1rem;
        color: #94A3B8; /* Gris claro para la fecha */
        font-variant-numeric: tabular-nums; /* Alineación perfecta si usas números */
    }
}
 .infoCard__Contro p:nth-child(1) {
    color: var(--primary-color);
    margin-bottom:0;
}

    

/* form de autorizar */
.ModalFormAtoriza{
    background-color: red;
}

</style>
<script type="text/javascript">
$(function(){
    $('#fileInput,#DivDatosCliente').hide();
    $("#DocResponsable").autocomplete({
        source: "disaBonificacion.php?TipoGrabar=<?php echo md5('AjaxBuscarDocResponsable');?>",
        minLength: 3, /* le decimos que espere hasta que haya 2 caracteres escritos */
        autoFocus: true,
        change: function (event, ui){
                if(ui.item == null || ui.item == undefined){
                    $(this).val("");
                }
            }
    });
    $("#Colegio").autocomplete({
		source: "disaBonificacion.php?TipoGrabar=<?php echo md5('AjaxBuscarSucursal');?>",
        minLength: 1, /* le decimos que espere hasta que haya 1 caracteres escritos */
        autoFocus: true,
        change: function (event, ui){
                if(ui.item == null || ui.item == undefined){
                    $(this).val("");
                }
			}
    });
    // Este codigo es para que funcione el elegir fecha en reportes y en enviar programacion.
	$.datepicker.regional['es'] = {
        closeText: 'Cerrar',
        prevText: '&#x3c;Ant',
        nextText: 'Sig&#x3e;',
        currentText: 'Hoy',
        monthNames: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'],
        monthNamesShort: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
        dayNames: ['Domingo', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'],
        dayNamesShort: ['Dom', 'Lun', 'Mar', 'Mié', 'Juv', 'Vie', 'Sáb'],
        dayNamesMin: ['Do', 'Lu', 'Ma', 'Mi', 'Ju', 'Vi', 'Sá'],
        weekHeader: 'Sm',
        dateFormat: 'dd/mm/yy',
        firstDay: 1,
        isRTL: false,
        showMonthAfterYear: false,
        yearSuffix: ''
    }
	$.datepicker.setDefaults($.datepicker.regional['es']);
    $("#FiltroFecha1,#FiltroFecha2,#Fecha1,#Fecha2,#Fecha1Programacion,#Fecha2Programacion").datepicker({ dateFormat: 'dd-mm-yy' });
    $('#DivLiquidar').on('input change', 'input, textarea', function() {
        TotalizarValorAlquiler();
    });
    <?php
    if($_GET['MostrarRegistro']==1){?>
        por q(<?php echo $_GET['FiltroIDSolicitud'];?>);
    <?php
    }?>
});

function consultarDatosUsuarioLogeado(terminoBusqueda) {

    $.ajax({
        url: "disabonificacion.php",
        type: 'GET',
        dataType: 'json',
        data: { 
            TipoGrabar: "<?php echo md5('AjaxObtenerDatosDocResponsable'); ?>", 
            term: terminoBusqueda 
        }
    })
    .done(function(respuesta) {

        if(respuesta) {
           $("#DocResponsable").val(respuesta.NomUsuario);
           mosntrarColegio(respuesta.PrimeraSucursal);
        }
    })
    .fail(function(xhr, status, error) {
        console.error("Error en la petición: ", error);
    });

    function mosntrarColegio(sucursal) {
        let tipoGrabar = '<?php echo md5('AjaxBuscarSucursal'); ?>';

        $.ajax({
            url: 'disabonificacion.php',
            type: 'GET', // Cambiado a GET para que coincida con tu PHP
            data: { 
                TipoGrabar: tipoGrabar, 
                term: sucursal // Enviamos solo el número
            }, 
            success: function(respuesta) {
                try {
                    // Si el PHP devuelve un string, lo convertimos a objeto
                    let sucursal = (typeof respuesta === "string") ? JSON.parse(respuesta) : respuesta;
                    
                    if(sucursal.length > 0) {
                        $("#Colegio").val(`${sucursal}`);
                    }
                } catch (e) {
                    console.error("Error al procesar JSON. El servidor respondió: ", respuesta);
                }
            },
            error: function(xhr, status, error) {
                console.error("Error en la petición: " + error);
            }
        });
    }
}

let contadorEventos = 1;

function AgregarCuadroDeEventos(){
   const contenedor = document.getElementById('eventos__registrados');
   const contador = document.getElementById('NumEventos');
   let eventoHtml = `
      <div id="Evento${contadorEventos+1}" class="inputs__modal inputs__bg${contadorEventos % 2 === 0 ? '1' : '2'}">
                           <input type="hidden" name="idDetalle${contadorEventos+1}" id="idDetalle${contadorEventos+1}">
                           <div class="">
                              <label>Fecha</label>
                              <input type="date" name="FechaClase${contadorEventos+1}" id="FechaClase${contadorEventos+1}" class="form-control" onChange="EscucharCamposFechas('FechaClase${contadorEventos+1}');">
                           </div>
                           <div class="">
                              <label>Modalidad</label>
                              <select name="Modalidad${contadorEventos+1}" id="Modalidad${contadorEventos+1}" class="form-control">
                                 <?php foreach ($mTipoSolicitud as $Valor){ ?>
                                 <option value='<?php echo  $Valor;?>'><?php echo  $Valor;?></option>
                                  <?php } ?>
                              </select>
                           </div>
                           <div class="">
                              <label>Hora Inicio</label>
                              <input type="time" name="HoraInicio${contadorEventos+1}" id="HoraInicio${contadorEventos+1}" class="form-control" 
                              onChange="EscucharCamposCrearEditar('general', 'HoraInicio${contadorEventos+1}', 'HoraFinal${contadorEventos+1}', 'TotalHoras${contadorEventos+1}', Evento${contadorEventos+1});">
                           </div>
                           <div class="">
                              <label>Hora Final</label>
                              <input type="time" name="HoraFinal${contadorEventos+1}" id="HoraFinal${contadorEventos+1}" class="form-control" 
                              onChange="EscucharCamposCrearEditar('general', 'HoraInicio${contadorEventos+1}', 'HoraFinal${contadorEventos+1}', 'TotalHoras${contadorEventos+1}', ${contadorEventos+1});">
                           </div>

                           <div class="">
                              <label>Total Horas</label>
                              <input type="text" name="TotalHoras${contadorEventos+1}" id="TotalHoras${contadorEventos+1}" class="form-control" readonly>
                           </div>
                           
                           <div class="descripcion__evento">
                              <label>Descripción De la clase</label>
                              <textarea name="DescripcionClase${contadorEventos+1}" id="DescripcionClase${contadorEventos+1}" rows="2" maxlength="200" class="form-control"></textarea>
                           </div>

                           <div class="contenedor__iconos">
                              <div onclick="EliminarEvento('Evento${contadorEventos+1}')" title="Eliminar Evento">
                                 <svg  xmlns="http://www.w3.org/2000/svg" width="24" height="24"  
                                    fill="#ea3425" viewBox="0 0 24 24" >
                                    <path d="M3 11h18v2H3z"></path>
                                 </svg>
                              </div>
                           </div>

                        </div>`;

   contenedor.insertAdjacentHTML('beforeend', eventoHtml);
   contadorEventos++;
   contador.textContent = `${contadorEventos} Eventos`;

}



function MostrarDatoObser(msg, mTipo=false){
	$("#DatoObser").hide();
	let mDiv = 'DatoObser';
	if(msg){
		document.getElementById(mDiv).innerHTML=msg;
	}
	$("#"+mDiv).show();
	setTimeout(function(){
				$("#"+mDiv).hide();
		}, 2000);
}

let objEventoHoras = {};
let objFechaEventos = {};

function EscucharCamposFechas(inputFecha) {
    const fechaInput = $(`#${inputFecha}`);
    const fechaValue = fechaInput.val();
    if (!fechaValue) return; 
    const fechasRegistradas = Object.values(objFechaEventos);
    if (fechasRegistradas.includes(fechaValue)) {
        Swal.fire({
            title: "¡Fecha Duplicada!",
            text: "Ya hay un evento registrado para esta fecha. No se pueden registrar dos eventos el mismo día.",
            icon: "error",
            confirmButtonColor: '#2563eb'
        });
        fechaInput.val('');
        delete objFechaEventos[inputFecha];
    } else {
        objFechaEventos[inputFecha] = fechaValue;
    }
}



function EscucharCamposCrearEditar(modo, inputIni, inputFin, inputToHoras, idEvento, idTextoHoras) {
    //no borrar ni por el carajo 
    const cerrarModalAprobacion = document.getElementById('cerrarAprobacion');
    cerrarModalAprobacion.addEventListener('click', function() {
      let inputHoras = document.getElementById("InputTotalHoras").value = '';
    });
    //no borrar ni por el carajo 
    const cerrarModalAprobacionUnder = document.getElementById('cerrarAprobacionUnder');
    cerrarModalAprobacionUnder.addEventListener('click', function() {
      let inputHoras = document.getElementById("InputTotalHoras").value = '';
    });
    //no borrar ni por el carajo 
    const BotAceptarFirmaResponsable = document.getElementById('BotAceptarFirmaResponsable');
    BotAceptarFirmaResponsable.addEventListener('click', function() {
      let inputHoras = document.getElementById("InputTotalHoras").value = '';
    });
    
    const horaIni = $(`#${inputIni}`);
    const horaFin = $(`#${inputFin}`);
    const totalHoras = $(`#${inputToHoras}`);

    if(modo === 'admin'){
      
      let inputHoras = document.getElementById("InputTotalHoras");
      const valorDeLaHora = $("#ValorHora").val() || 0;

      if(inputHoras.value == ''){
        let valorDeLaHoraInt = parseInt(valorDeLaHora);
        let horasCalculadas = document.getElementById(idTextoHoras).textContent || 0;
        horasCalculadas = parseInt(horasCalculadas);
        $("#ValorTotal").val(valorDeLaHoraInt * horasCalculadas);
        inputHoras.value = idTextoHoras;                                   
      }else{
        let valorDeLaHoraInt = parseInt(valorDeLaHora);
        let horasCalculadas = document.getElementById(inputHoras.value).textContent || 0;
        inputHorasInt = parseInt(horasCalculadas);
        $("#ValorTotal").val(valorDeLaHoraInt * inputHorasInt);
      }




      return;

    }else if(modo === 'general'){
        if(!horaIni.val() == '' && !horaFin.val() == '' ){

            horasCalculadas = CalularHoras(horaIni.val(), horaFin.val());
            $(`#${inputToHoras}`).val(horasCalculadas);
            if(inputIni === 'HoraInicio1'){
                objEventoHoras['Evento1'] = horasCalculadas;
            }else if(inputIni === 'HoraInicio2'){
                objEventoHoras['Evento2'] = horasCalculadas;
            }else if(inputIni === 'HoraInicio3'){
                objEventoHoras['Evento3'] = horasCalculadas;
            }else if(inputIni === 'HoraInicio4'){
                objEventoHoras['Evento4'] = horasCalculadas;
            }else if(inputIni === 'HoraInicio5'){
                objEventoHoras['Evento5'] = horasCalculadas;
            }else if(inputIni === 'HoraInicio6'){
                objEventoHoras['Evento6'] = horasCalculadas;
            }else if(inputIni === 'HoraInicio7'){
                objEventoHoras['Evento7'] = horasCalculadas;
            }else if(inputIni === 'HoraInicio8'){
                objEventoHoras['Evento8'] = horasCalculadas;
            }else if(inputIni === 'HoraInicio9'){
                objEventoHoras['Evento9'] = horasCalculadas;
            }else if(inputIni === 'HoraInicio10'){
                objEventoHoras['Evento10'] = horasCalculadas;
            }else if(inputIni === 'HoraInicio11'){
                objEventoHoras['Evento11'] = horasCalculadas;
            }else if(inputIni === 'HoraInicio12'){
                objEventoHoras['Evento12'] = horasCalculadas;
            }else if(inputIni === 'HoraInicio13'){
                objEventoHoras['Evento13'] = horasCalculadas;
            }else if(inputIni === 'HoraInicio14'){
                objEventoHoras['Evento14'] = horasCalculadas;
            }else if(inputIni === 'HoraInicio15'){
                objEventoHoras['Evento15'] = horasCalculadas;
            }else{
              objEventoHoras['Evento' + idEvento] = horasCalculadas;
            }
            
            // esta es la mas optima pero me da poblemas cuando las fechas se repiten, por eso hice el if else de arriba, pero si se arregla el problema de las fechas repetidas se puede volver a esta linea y eliminar el if else
            // if(contadorEventos < 2){
            //   objEventoHoras['Evento1'] = horasCalculadas;
            // }else{
            //   objEventoHoras['Evento' + idEvento] = horasCalculadas;
            // }

            calcularTotalHoras();
            return;
        }
    }else if (modo === 'fecha') {
        let fechaInput = $("#FechaClase").val(); 

        // const noPuedeAdministrar = <?= !($PuedeAdministrar) ? 'true' : 'false' ?>;
        const noPuedeAdministrar = false;
        if(noPuedeAdministrar){

            if (fechaInput !== '') {

                const fechaSeleccionada = new Date(fechaInput + 'T00:00:00');
                const hoy = new Date();
                hoy.setHours(0, 0, 0, 0);

                const ayer = new Date();
                ayer.setDate(hoy.getDate() - 1);
                ayer.setHours(0, 0, 0, 0);

                const esHoy = fechaSeleccionada.getTime() === hoy.getTime();
                const esAyer = fechaSeleccionada.getTime() === ayer.getTime();

                if (esHoy || esAyer) {
                    return true; 
                } else {
                    $("#FechaClase").val('');
                    fechaInput = '';
                    return false;
                }
            }
        }
        return true;
    }
}

function calcularTotalHoras(){
    const totalHorasAcumuladas = document.getElementById('TotalHorasAcumuladas');
    const horasRegistradas = Object.values(objEventoHoras);
    const totalSuma = horasRegistradas.reduce((acumulador, valorActual) => {
        return acumulador + valorActual;
    }, 0);
    totalHorasAcumuladas.textContent =  `${totalSuma} horas`;
}

function EliminarEvento(idEvento){
   const evento = document.getElementById(idEvento);
    
    Swal.fire({
    title: "¿Estás seguro?",
    text: "El detalle del evento será eliminado.",
    icon: "warning",
    showCancelButton: true,
    confirmButtonColor: "#dc2626",
    cancelButtonColor: "#64748b", 
    confirmButtonText: "Sí, borrar detalle",
    cancelButtonText: "Cancelar",
    reverseButtons: true 
  }).then((result) => {
    if (result.isConfirmed) {
                                          
      if(evento){
         evento.remove();
         contadorEventos--;
         document.getElementById('NumEventos').textContent = `${contadorEventos} Eventos`;
      }
      delete objEventoHoras[idEvento];
      calcularTotalHoras();
    }
  });

}


function CalularHoras(horaini, horaFin) {
  // Convierte "HH:MM" (24h)
  function toMinutes(t) {

    if (!t) return null;
    t = String(t).trim();
    
    if(t.length === 8){
        t = t.slice(0, -3);
    }

    // Formato 24h: "HH:MM" (input type="time")
    const m24 = t.match(/^(\d{1,2}):(\d{2})$/);
    if (m24) {
      const h = parseInt(m24[1], 10);
      const m = parseInt(m24[2], 10);
      return h * 60 + m;
    }

    return null; // Formato no válido
  }

  const ini = toMinutes(horaini);
  const fin = toMinutes(horaFin);

  if (ini === null || fin === null) return 0;

  let diff = fin - ini;

  // Si la hora final es menor, asumimos cruce de medianoche
  if (diff < 0) diff += 24 * 60;

  // Devuelve SOLO horas completas (entero hacia abajo)
  return Math.floor(diff / 60);
}

function MostrarDivEditarSolicitud(IDBonificacion='Nuevo'){
    
  if(IDBonificacion == 'Nuevo'){
    $("#EsNuevo").val(1);
    consultarDatosUsuarioLogeado();
    const bntAddEventos = document.getElementById('bntAddEventos');
    bntAddEventos.classList.remove('hidden');
     objEventoHoras = {};
     objFechaEventos = {};
     calcularTotalHoras();
    $('#idDetalle1').val('');
  }

	$("#BotsEditarSolicitud").show();
	$("#FrmEditarSolicitud").find("input,select,textarea").removeClass("alert-danger");

  $('#FrmEditarSolicitud')[0].reset();
  document.FrmEditarSolicitud.IDSolicitud.value = IDBonificacion;
	if(IDBonificacion>0){

		$.ajax({
			type: "get",
			url: 'disabonificacion.php',
			data: 'TipoModificar=<?php echo md5('AjaxJorDatosSolicitud'.date('d'));?>&IDBonificacion='+IDBonificacion,
			cache: false,
			dataType: 'json',
			success: function(data){ //Si se ejecuta correctamente.
				if(data.Mensaje=="Error"){
          Swal.fire({ title: "Error", text: "Se presentó un error", icon: "error", confirmButtonColor: '#2563eb' });
				}else{

          let NumeroEventos = data.Detalles.length;
           objEventoHoras = {};

          $("#DocResponsable").val(data.Docente);
          $("#Colegio").val(data.Colegio);
          $('#idDetalle1').val('');
          for(let i = 1; i <= NumeroEventos; i++){
            if(i > 1 && data.Detalles.length > 1){
              AgregarCuadroDeEventos();
            }
                objEventoHoras['Evento' + i] = parseInt(data.Detalles[i-1].TotalHoras);
                $('#idDetalle' + i).val(data.Detalles[i-1].IDBonificacionDetalle);
                $("#FechaClase" + i).val(data.Detalles[i-1].Fecha);
                $("#Modalidad" + i).val(data.Detalles[i-1].ModoTrabajo);
                $("#DescripcionClase" + i).val(data.Detalles[i-1].Observacion);
                $("#HoraInicio" + i).val(data.Detalles[i-1].HoraIni);
                $("#HoraFinal" + i).val(data.Detalles[i-1].HoraFin);
                $("#TotalHoras" + i).val(data.Detalles[i-1].TotalHoras)
                $("#ValorTotal1").val(data.Detalles[0].valorTotal)
          }
				}
          calcularTotalHoras();
          const contenderBotonBorrar = document.querySelectorAll('.contenedor__iconos');
          contenderBotonBorrar.forEach(element => {
            element.classList.add('hidden');
          });
			},
			error: function(data){
          Swal.fire({ title: "Error", text: "Se presentó un error al guardar  editar", icon: "error", confirmButtonColor: '#2563eb' });
				return false;
			}
		});
	}
	$("#ModalEditarSolicitud").modal('show');
  // ELIMINAR TODAS LAS FILAS DE EVENTOS EXCEPTO LA PRIMERA, Y LIMPIAR LOS CAMPOS DE LA PRIMERA FILA
  $('#eventos__registrados').find('.inputs__modal').remove();
  $('#FechaClase1, #HoraInicio1, #HoraFinal1, #TotalHoras1, #DescripcionClase1').val('');
  contadorEventos = 1;
  NumEventos.textContent = `${contadorEventos} Eventos`;
}

function EnviarEditarSolicitud(){//Enviar los dato en un ajax
   
   //# simpre sera verdadero, pero lo dejo por si en algun momento se necesita validar algo solo de fecha. 
    if(!EscucharCamposCrearEditar('fecha')){
       Swal.fire("Ups!", "Fecha no permitida. Solo puedes registrar clases de hoy o del día anterior.", "info");
    }

    $("#BotsEditarSolicitud").hide();
    let mCampos="#DocResponsable1, #Colegio1, #FechaClase1, #HoraInicio1, #HoraFinal1, #DescripcionClase1";
    let mRetorno=true;
    $("#DocResponsable" + mCampos).each(function(){
      if(!($(this).val())){
        mRetorno=false;
        $(this).addClass("alert-danger");
      }
    });

   // recorrer todos los campos que tienen un numero al lado del input para validar que no esten vacios, por ejemplo: HoraInicio1, HoraInicio2, etc.
    for(let i = 1; i <= contadorEventos; i++){
        $(`#FechaClase${i}, #HoraInicio${i}, #HoraFinal${i}, #DescripcionClase${i}`).each(function(){
            if(!($(this).val())){
                mRetorno=false;
                $(this).addClass("alert-danger");
            }
        });
    }
  
    if(mRetorno){
      //# Mostrar loading.
      Swal.fire({
        title: 'Grabando, por favor espere.',
        html: 'Por favor espere',
        allowOutsideClick: false,
        didOpen: () => {
          Swal.showLoading();
        }
      });

		document.FrmEditarSolicitud.TipoGrabar.value='<?php echo md5('GrabarSolicitud'.date('d'));?>';
		document.FrmEditarSolicitud.TipoModificar.value='<?php echo md5('JorGrabarSolicitud'.date('d'));?>';
		document.FrmEditarSolicitud.numeroEventos.value = contadorEventos;
		var f =   new FormData(document.getElementById('FrmEditarSolicitud'));

		$.ajax({
			url: "disabonificacion.php",
			type:'post',
			cache: false,
			data: f,
			dataType: "html",
			processData: false,
			contentType: false
		}).done(function(html){
            console.log(html)
			if(html.substring(0,5)=='Hecho'){

                Swal.fire({
                    title: "Estado actualizado!",
                    text: 'Solicitud Guardada',
                    icon: "success",
                    confirmButtonColor: '#2563eb'
                });

                  contadorEventos = 1; 

	            $("#FiltroIDSolicitud").val(html.replace('Hecho',''));
                if($("#EsNuevo").val()==1){
	               $("#MostrarRegistro").val(1);
                }
                setTimeout(() => {
                    window.location.reload();
                }, 1000);
			}else{
				$("#BotsEditarSolicitud").show();
                Swal.fire("Ups!", html, "error");

			}
		});
	}else{
		$("#BotsEditarSolicitud").show();
        Swal.fire({ title: "Upss", text: "Los campos resaltados son obligatorios, o presentan algún inconveniente.", icon: "info", confirmButtonColor: '#2563eb' });
	}
}
function MostrarDivConsultarSolicitud(mIDSolicitud){
    Swal.fire({
        toast: true,
        position: "top-end",
        icon: "success",
        title: "Procesando",
        showConfirmButton: false,
        timer: 2200
    });
    $("#DivBodyConsultarSolicitud").load("disabonificacion.php?TipoModificar=<?php echo md5('JorMostrarConsultarSolicitud'.date('d'));?>&IDSolicitud="+mIDSolicitud,
        function(responseTxt, statusTxt, xhr){
            $("#ModalConsultarSolicitud").modal('show');
        }
    );
}

function MostrarDivAutorizacion(mIDSolicitud){
    Swal.fire({
        toast: true,
        position: "top-end",
        icon: "success",
        title: "Procesando",
        showConfirmButton: false,
        timer: 2200
    });
    $("#DivConsultarSolicitudAutorizacion").load("disabonificacion.php?TipoModificar=<?php echo md5('JorMostrarConsultarSolicitud'.date('d'));?>&IDSolicitud="+mIDSolicitud,
        function(responseTxt, statusTxt, xhr){
            $("#DivBotsAutorizacion").show();
            $("#FrmAutorizacion").find("input:text,select,textarea").removeClass("alert-danger"); //Ojo, solo se deben incluir en input los text, porque se pierden los efectos de los botones
            $('#FrmAutorizacion')[0].reset();
            document.FrmAutorizacion.IDSolicitudAutorizar.value = mIDSolicitud;
            $("#ModalAutorizacion").modal('show');
        }
    );
}
function EnviarAutorizacion() {
    $("#DivBotsAutorizacion").hide(); //que raro! borrar
	$("#FrmAutorizacion").find("input[type=number], textarea").removeClass("alert-danger");
    mCampos="#ObsAutoriza";
	mRetorno=true;
    $("#FrmAutorizacion " + mCampos).each(function(){
        if (!($(this).val())) {
            mRetorno = false;
            $(this).addClass("alert-danger");
        }
    });
    if (mRetorno){
        Swal.fire({
            title: 'Grabando, por favor espere.',
            html: 'Por favor espere',
            allowOutsideClick: false,
            didOpen: () => {
              Swal.showLoading();
            }
        });
        
        document.FrmAutorizacion.TipoGrabar.value = 'GrabarAutorizacion';
        document.FrmAutorizacion.TipoModificar.value = '<?php echo md5('JorGrabarAutorizacion' . date('d')); ?>';
        var f = new FormData(document.getElementById('FrmAutorizacion'));
        $.ajax({
            url: "disabonificacion.php",
            type: 'post',
            cache: false,
            data: f,
            dataType: "html",
            processData: false,
            contentType: false
        }).done(function(html) {
            console.log(html);
            if (html) {
                $("#DivBotsAutorizacion").show();
                Swal.fire({ title: "Error", text: html , icon: "error", confirmButtonColor: '#eb3f25' });
            } else {
                Swal.fire({
                    title: "Autorizacion Exitosa!",
                    text: 'Los datos se grabaron.',
                    icon: "success",
                    confirmButtonColor: '#2563eb'
                });
                setTimeout(() => {
                    location.reload();
                }, 1200);
            }
        });
    } else {
        $("#DivBotsAutorizacion").show();
        Swal.fire({ title: "Upss", text: "Los campos resaltados son obligatorios, o presentan algún inconveniente." , icon: "info", confirmButtonColor: '#2563eb' });
    }
}
function MostrarDivRechazar(mIDSolicitud){
    Swal.fire({
        toast: true,
        position: "top-end",
        icon: "success",
        title: "Procesando",
        showConfirmButton: false,
        timer: 2200
    });
    $("#DivConsultarSolicitudRechazar").load("disabonificacion.php?TipoModificar=<?php echo md5('JorMostrarConsultarSolicitud'.date('d'));?>&IDSolicitud="+mIDSolicitud,
        function(responseTxt, statusTxt, xhr){
            $("#DivBotsRechazar").show();
            $("#FrmRechazar").find("input:text,select,textarea").removeClass("alert-danger"); //Ojo, solo se deben incluir en input los text, porque se pierden los efectos de los botones
            $('#FrmRechazar')[0].reset();
            document.FrmRechazar.IDSolicitudRechazar.value = mIDSolicitud;
            $("#ModalRechazar").modal('show');
        }
    );
}
function EnviarRechazar() {
    Swal.fire({
        toast: true,
        position: "top-end",
        icon: "success",
        title: "Procesando",
        showConfirmButton: false,
        timer: 2200
    });
    $("#DivBotsRechazar").hide();
    $("#FrmRechazar").find("input:text,select,textarea").removeClass("alert-danger");
    mRetorno = true;
    $("#FrmRechazar").find("input:text,select,textarea").each(function() {
        if (!($(this).val())) {
            mRetorno = false;
            $(this).addClass("alert-danger");
        }
    });
    if (mRetorno){
        Swal.fire({
            toast: true,
            position: "top-end",
            icon: "success",
            title: "Espere la confirmación de envío del correo",
            showConfirmButton: false,
            timer: 2200
        });
        document.FrmRechazar.TipoGrabar.value = 'GrabarRechazar';
        document.FrmRechazar.TipoModificar.value = '<?php echo md5('JorGrabarRechazar' . date('d')); ?>';
        var f = new FormData(document.getElementById('FrmRechazar'));
        $.ajax({
            url: "disabonificacion.php",
            type: 'post',
            cache: false,
            data: f,
            dataType: "html",
            processData: false,
            contentType: false
        }).done(function(html) {
            if (html) {
                $("#DivBotsRechazar").show();
                Swal.fire({ title: "Error", text: html , icon: "Error", confirmButtonColor: '#eb3f25' });
            } else {
                Swal.fire({ title: "Info", text: "Los datos se grabaron." , icon: "success", confirmButtonColor: '#2563eb' });
                setTimeout(() => {
                    location.reload();
                }, 1500);
            }
        });
    } else {
        $("#DivBotsRechazar").show();
        Swal.fire({ title: "Info", text: "Los campos resaltados son obligatorios, o presentan algún inconveniente." , icon: "error", confirmButtonColor: '#2563eb' });
    }
}
function MostrarDivRevision(mIDSolicitud){
    Swal.fire({
        toast: true,
        position: "top-end",
        icon: "success",
        title: "Procesando",
        showConfirmButton: false,
        timer: 2200
    });
    $("#DivConsultarFirmaResponsable").load("disabonificacion.php?TipoModificar=<?php echo md5('JorMostrarConsultarSolicitud'.date('d'));?>&IDSolicitud="+mIDSolicitud,
        function(responseTxt, statusTxt, xhr){
            $("#DivBotsFirmaResponsable").show();
            $("#FrmFirmaResponsable").find("input:text,select,textarea").removeClass("alert-danger"); //Ojo, solo se deben incluir en input los text, porque se pierden los efectos de los botones
            $('#FrmFirmaResponsable')[0].reset();
            document.FrmFirmaResponsable.IDRevision.value = mIDSolicitud;
            $('#FrmFirmaResponsable,#BotAceptarFirmaResponsable').show();
            $("#ModalFirmaResponsable").modal('show');
            EscucharCamposCrearEditar('admin', '', '', '', '', `TotalHorasText${mIDSolicitud}`);
        }
    );
}
function EnviarRevision() {
    Swal.fire({
        toast: true,
        position: "top-end",
        icon: "success",
        title: "Procesando",
        showConfirmButton: false,
        timer: 2200
    });
    $("#DivBotsFirmaResponsable").hide();
    $("#FrmFirmaResponsable").find("input:text,select,textarea").removeClass("alert-danger");
    mRetorno = true;
    $("#FrmFirmaResponsable").find("input:text,select,textarea").each(function(){
        if (!($(this).val())) {
            mRetorno = false;
            $(this).addClass("alert-danger");
        }
    });
    if (mRetorno) {

        Swal.fire({
            title: 'Grabando, por favor espere.',
            html: 'Por favor espere',
            allowOutsideClick: false,
            didOpen: () => {
              Swal.showLoading();
            }
        });

        document.FrmFirmaResponsable.TipoGrabar.value = 'GrabarFirmaResponsable';
        document.FrmFirmaResponsable.TipoModificar.value = '<?php echo md5('JorGrabarFirmaResponsable' . date('d')); ?>';
        var f = new FormData(document.getElementById('FrmFirmaResponsable'));
        $.ajax({
            url: "disabonificacion.php",
            type: 'post',
            cache: false,
            data: f,
            dataType: "html",
            processData: false,
            contentType: false
        }).done(function(html) {
            if (html) {
                $("#DivBotsFirmaResponsable").show();
                MostrarDatoObser(html);
                Swal.fire({ title: "Error", text: html, icon: "error", confirmButtonColor: '#2563eb' });

            } else {

				Swal.fire({
                    title: "Revision Exitosa!",
                    text: 'La aprobación se ha guardado',
                    icon: "success",
                    confirmButtonColor: '#2563eb'
                });
                setTimeout(() => {
                    location.reload();
                }, 1200);
            }
        });
    } else {
        $("#DivBotsFirmaResponsable").show();
        Swal.fire({ title: "Error", text:"Los campos resaltados son obligatorios, o presentan algún inconveniente." , icon: "error", confirmButtonColor: '#2563eb' });
    }
}
function MostrarDivCierreSolicitud(mIDSolicitud){
    Swal.fire({
        toast: true,
        position: "top-end",
        icon: "success",
        title: "Procesando",
        showConfirmButton: false,
        timer: 2200
    });
    $("#DivConsultarSolicitudCierre").load("disabonificacion.php?TipoModificar=<?php echo md5('JorMostrarConsultarSolicitud'.date('d'));?>&IDSolicitud="+mIDSolicitud,
        function(responseTxt, statusTxt, xhr){
            $("#DivBotsCierreSolicitud").show();
            $("#FrmCierreSolicitud").find("input:text,select,textarea").removeClass("alert-danger"); //Ojo, solo se deben incluir en input los text, porque se pierden los efectos de los botones
            $('#FrmCierreSolicitud')[0].reset();
            document.FrmCierreSolicitud.IDSolicitudFinaliza.value = mIDSolicitud;
            $('#FrmCierreSolicitud,#BotAceptarCierreSolicitud').show();
            $("#ModalCierreSolicitud").modal('show');
        }
    );
}
function EnviarCierreSolicitud() {
    Swal.fire({
        toast: true,
        position: "top-end",
        icon: "success",
        title: "Procesando",
        showConfirmButton: false,
        timer: 2200
    });
    $("#DivBotsCierreSolicitud").hide();
    $("#FrmCierreSolicitud").find("input:text,select,textarea").removeClass("alert-danger");
    mRetorno = true;
    $("#FrmCierreSolicitud").find("input:text,select,textarea").each(function() {
        if (!($(this).val())) {
            mRetorno = false;
            $(this).addClass("alert-danger");
        }
    });
    if (mRetorno) {
        Swal.fire({
            title: 'Grabando, por favor espere.',
            html: 'Por favor espere',
            allowOutsideClick: false,
            didOpen: () => {
              Swal.showLoading();
            }
        });
        document.FrmCierreSolicitud.TipoGrabar.value = 'GrabarCierreSolicitud';
        document.FrmCierreSolicitud.TipoModificar.value = '<?php echo md5('JorGrabarCierreSolicitud' . date('d')); ?>';
        var f = new FormData(document.getElementById('FrmCierreSolicitud'));
        $.ajax({
            url: "disabonificacion.php",
            type: 'post',
            cache: false,
            data: f,
            dataType: "html",
            processData: false,
            contentType: false
        }).done(function(html) {
            if (html.substring(0, 5) == 'Hecho') {
				    Swal.fire({
                        title: "Info",
                        text: "¡Solicitud Finalizada!",
                        icon: "success",
                        confirmButtonColor: '#2563eb'
                    });
                    setTimeout("location.reload()", 800);
            } else {
                    Swal.fire({
                        title: "Error",
                        text: "¡No se pudo guardar los cambios!",
                        icon: "error",
                        confirmButtonColor: '#2563eb'
                    });
            }
        });
    } else {
        $("#DivBotsCierreSolicitud").show();
        Swal.fire({ title: "Error", text:"Los campos resaltados son obligatorios, o presentan algún inconveniente." , icon: "error", confirmButtonColor: '#2563eb' });
    }
}
function Imprimir(mDiv){
    var contentToPrint = $('#'+mDiv).html();
    var w = window.open();
    w.document.write(contentToPrint);
    w.print();
    w.close();
}
function ReversarAutoriza(mIDSolicitud, rechazada){
    Swal.fire({
        title: "¿Estas seguro de reversar esta solicitud?",
        text: "Procesando..!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Si, Reversar!"
        }).then((result) => {
        if (result.isConfirmed) {

            $.ajax({
			url: "disabonificacion.php",
			type:'post',
			cache: false,
			data:{	TipoGrabar: 'ReversarAutoriza',
					TipoModificar: '<?php echo md5('JorReversarAutoriza'.date('d'));?>',
					IDSolicitud: mIDSolicitud,
                    Rechazada: rechazada
				}
            }).done(function(html){
                if(html){
                    Swal.fire({ title: "Error", text: html, icon: "error", confirmButtonColor: '#2563eb' });
                }else{

                    Swal.fire({
                    title: "Reversado!",
                    text: "Las autorizaciones se reversaron correctamente.",
                    icon: "success"
                    });
                    setTimeout("location.reload()", 800);
                }
            });

        }
    });
	
}
function ReversarRevision(mIDSolicitud){
    Swal.fire({
        title: "¿Estas seguro de reversar esta solicitud?",
        text: "Procesando..!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Si, Reversar!"
        }).then((result) => {
        if (result.isConfirmed) {

            $.ajax({
			url: "disabonificacion.php",
			type:'post',
			cache: false,
			data:{	TipoGrabar: 'ReversarRevision',
					TipoModificar: '<?php echo md5('JorReversarAutoriza'.date('d'));?>',
					IDSolicitud: mIDSolicitud
				}
            }).done(function(html){
                if(html){
                    Swal.fire({ title: "Error", text: html, icon: "error", confirmButtonColor: '#2563eb' });
                }else{

                    Swal.fire({
                    title: "Reversado!",
                    text: "El estado de revision y aprobación se reversó correctamente.",
                    icon: "success"
                    });
                    setTimeout("location.reload()", 800);
                }
            });

        }
    });
	
}

function formatBytes(bytes, decimals = 2) {
  if (bytes === 0) return '0 B';
  const k = 1024;
  const dm = decimals < 0 ? 0 : decimals;
  const sizes = ['B', 'KB', 'MB', 'GB', 'TB'];
  const i = Math.floor(Math.log(bytes) / Math.log(k));
  return parseFloat((bytes / Math.pow(k, i)).toFixed(dm)) + ' ' + sizes[i];
}

function MonstrarNombreFile() {
  const input = $('#fileInput')[0];
  const files = input?.files;

  const $zone = $('#nameFileZone');
  $zone.empty(); // limpiamos contenido previo

  if (!files || files.length === 0) {
    $zone.append($('<p>').text('No hay archivos seleccionados.'));
    return;
  }

  // Contenedor principal
  const $container = $('<div class="files-preview"></div>');
  const $list = $('<ul class="files-list"></ul>');

  Array.from(files).forEach((f, idx) => {
    const $item = $('<li class="file-item"></li>');
    const $meta = $('<div class="file-meta"></div>');

    const $name = $('<strong class="file-name"></strong>').text(f.name);
    const $size = $('<span class="file-size"></span>').text(' · ' + formatBytes(f.size));

    $meta.append($name, $size);
    $item.append($meta);

    $list.append($item);
  });

  $container.append($list);
  $zone.append($container);
  
  const $boton = $('#bottonZone');
  $boton.removeClass('bottonZone').addClass('bottonZoneGreen');

}

function EnviarFilesSolicitud(idSolicitud){
    // Obtener el archivo seleccionado por el usuario
    let fileInput = $('#fileInput')[0];
    let files = fileInput.files;  

    if(!files || files.length === 0){
        Swal.fire({
          title: "Ups",
          html: `Debes selecionar un archivo!`,
          icon: "info"
        });
        return;
    }

    let arrayFiles = [];
    Array.from(files).forEach((f, idx) => {
        let dataFile = {};
        dataFile['NombreArchivoOrg'] = f.name;
        dataFile['Tamanio'] = f.size;
        arrayFiles.push(dataFile);
    }); 

    let mensaje = files.length > 1 ? `Desea cargar estos ${files.length} archivos`  : `Desea cargar el archivo ${files[0].name}` 
    
    Swal.fire({
            title: mensaje,
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Sí, confirmar',
            cancelButtonText: 'Cancelar',
            confirmButtonColor: '#10b981',
            cancelButtonColor: '#ef4444',
            reverseButtons: true
          }).then((result) => {

            if (result.isConfirmed) {
                $.ajax({
                    url: 'disabonificacion.php?TipoModificar=<?php echo md5('JorSolicitarToken'.date('d'));?>',
                    type: 'POST',
                    dataType: 'json',
                    cache: false,
                    data: {'IDSolicitud': idSolicitud, 'arrayFiles': JSON.stringify(arrayFiles)},
                    success: function(response){
                        let token = response.access_token;
                        let driveId = response.driveId;
                        let detallesArchivos = response.archivos;
                        uploadMultipleToOneDrive(files, token, driveId, detallesArchivos, idSolicitud);
                    },
                    error: function(response){
                        Swal.fire({ title: "Error", text:'Error al obtener el token de acceso en nombre del usuario específico', icon: "error", confirmButtonColor: '#2563eb' });
                    }
                });
            }
    });
    return;
}
function uploadMultipleToOneDrive(files, token, driveId, detallesArchivos, idSolicitud) {
    let index = 0;
    
    // 1. Mostrar el Swal inicial de progreso
    Swal.fire({
        title: 'Iniciando carga...',
        html: '<div id="swal-file-name" style="margin-bottom:10px; font-weight:bold; color:#1e3a8a;"></div>' +
              '<div style="width:100%; background:#e2e8f0; border-radius:10px; overflow:hidden;">' +
              '<div id="swal-progress-bar" style="width:0%; height:12px; background:#2563eb; transition:width 0.3s ease;"></div>' +
              '</div>' +
              '<div id="swal-progress-text" style="margin-top:8px; font-size:12px; color:#64748b;">Preparando archivos...</div>',
        showConfirmButton: false,
        allowOutsideClick: false,
        allowEscapeKey: false,
        didOpen: () => {
            Swal.showLoading();
            subirSiguiente(); // Iniciar proceso una vez abierto el modal
        }
    });

    function subirSiguiente() {
        if (index >= detallesArchivos.length) {
            Swal.fire({
                title: "¡Carga Exitosa!",
                text: "Todos los archivos se procesaron correctamente.",
                icon: "success",
                confirmButtonColor: '#1e3a8a'
            });
            MostrarDivConsultarSolicitud(idSolicitud);
            return;
        }

        let detalle = detallesArchivos[index];
        let file = Array.from(files).find(f => f.name === detalle.NombreArchivoOrg);

        if (!file) {
            index++;
            subirSiguiente();
            return;
        }

        // Actualizar UI del Swal para el archivo actual
        document.getElementById('swal-file-name').innerText = "Subiendo: " + detalle.NombreArchivoOrg;
        document.getElementById('swal-progress-text').innerText = `Archivo ${index + 1} de ${detallesArchivos.length}`;

        let url = `https://graph.microsoft.com/v1.0/drives/${driveId}/root:/${detalle.NombreArchivoDest}:/content`;
        
        let xhr = new XMLHttpRequest();
        xhr.upload.onprogress = function(e) {
            if (e.lengthComputable) {
                let percent = Math.round((e.loaded / e.total) * 100);
                // Actualizar barra de progreso interna del Swal
                let bar = document.getElementById('swal-progress-bar');
                if(bar) bar.style.width = percent + "%";
            }
        };

        xhr.onload = function() {
            if (xhr.status >= 200 && xhr.status < 300) {
                let response = JSON.parse(xhr.responseText);
                
                // Actualizar metadata vía AJAX
                $.ajax({
                    url: 'disabonificacion.php?TipoModificar=<?php echo md5('JorActualizarFile_y_MetaData'.date('d'));?>',
                    type: 'POST',
                    dataType: 'json',
                    data: {
                        "FileID": response.id,
                        "IDArchivo": detalle.IDArchivo,
                        "URL": response.webUrl
                    },
                    success: function() {
                        index++;
                        // Reiniciar barra para el siguiente archivo antes de llamar
                        let bar = document.getElementById('swal-progress-bar');
                        if(bar) bar.style.width = "0%";
                        subirSiguiente(); 
                    },
                    error: function() {
                        Swal.fire("Error", "Error actualizando metadata en el servidor", "error");
                    }
                });
            } else {
                Swal.fire("Error", "OneDrive rechazó la carga: " + xhr.statusText, "error");
            }
        };

        xhr.onerror = () => Swal.fire("Error", "Error de conexión con Microsoft Graph", "error");

        xhr.open('PUT', url, true);
        xhr.setRequestHeader('Authorization', 'Bearer ' + token);
        xhr.setRequestHeader('Content-Type', 'application/octet-stream');
        xhr.send(file);
    }
}
function ObtenerAccesoArchivo(mIDArchivo) {
    Swal.fire({
        title: "Solicitar Acceso",
        text: "Se procesará una solicitud de acceso al archivo #" + mIDArchivo + ". Use esta opción únicamente si presenta errores al intentar visualizar el documento.",
        icon: "info",
        showCancelButton: true,
        confirmButtonColor: "#1e3a8a", // Azul institucional
        cancelButtonColor: "#64748b",
        confirmButtonText: "Sí, obtener acceso",
        cancelButtonText: "Cancelar",
        footer: '<span style="font-size: 11px; color: #94a3b8;">Sistema de Gestión de Permisos DISA</span>'
    }).then((result) => {
        if (result.isConfirmed) {
            
            // Mostrar progreso
            Swal.fire({
                title: 'Procesando...',
                text: 'Sincronizando permisos con el servidor.',
                allowOutsideClick: false,
                didOpen: () => { Swal.showLoading(); }
            });

            $.ajax({
                url: "disabonificacion.php",
                type: 'post',
                cache: false,
                data: {
                    TipoGrabar: 'ObtenerAccesoArchivo',
                    TipoModificar: '<?php echo md5('JorObtenerAccesoArchivo'.date('d'));?>',
                    IDArchivo: mIDArchivo
                }
            }).done(function(html) {
                Swal.close();
                Swal.fire({
                    title: "Resultado",
                    text: html,
                    icon: "info",
                    confirmButtonColor: '#2563eb'
                });
            }).fail(function() {
                Swal.fire({
                    title: "Error de conexión",
                    text: "No se pudo completar la solicitud de acceso.",
                    icon: "error",
                    confirmButtonColor: '#dc2626'
                });
            });
        }
    });
}
function BorrarArchivo(mIDArchivo, mIDBonificacion) {
    Swal.fire({
        title: "¿Estás seguro?",
        text: "El archivo será eliminado permanentemente del registro.",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#dc2626", // Rojo para acciones destructivas
        cancelButtonColor: "#64748b", // Gris pizarra
        confirmButtonText: "Sí, borrar archivo",
        cancelButtonText: "Cancelar",
        reverseButtons: true // Pone el botón de cancelar a la izquierda
    }).then((result) => {
        if (result.isConfirmed) {
            
            // Mostrar estado de carga mientras se borra
            Swal.fire({
                title: 'Eliminando...',
                html: 'Por favor espere un momento.',
                allowOutsideClick: false,
                didOpen: () => { Swal.showLoading(); }
            });

            $.ajax({
                url: "disabonificacion.php",
                type: 'post',
                cache: false,
                data: {
                    TipoGrabar: 'BorrarArchivo',
                    TipoModificar: '<?php echo md5('JorBorrarArchivo'.date('d'));?>',
                    IDArchivo: mIDArchivo
                }
            }).done(function(html) {
                if (html) {
                    // Si el servidor devuelve texto, lo tratamos como error
                    Swal.fire({
                        title: "Error",
                        text: html,
                        icon: "error",
                        confirmButtonColor: '#2563eb'
                    });
                } else {
                    // Éxito
                    Swal.fire({
                        title: "¡Eliminado!",
                        text: "El archivo ha sido borrado correctamente.",
                        icon: "success",
                        timer: 2000,
                        showConfirmButton: false
                    });
                    
                    // Actualizar la vista
                    MostrarDivConsultarSolicitud(mIDBonificacion);
                }
            }).fail(function() {
                Swal.fire("Error", "No se pudo conectar con el servidor.", "error");
            });
        }
    });
}


function MostrarDivEnviarProgramacion() {
    $("#ModalEnviarProgramacion").modal('show');
}
function EnviarEnviarProgramacion() {
    $("#FrmEnviarProgramacion").find("input:text,select,textarea").removeClass("alert-danger");
    mCampos="#Fecha1Programacion,#Fecha2Programacion";
	mRetorno=true;
    $("#FrmEnviarProgramacion " + mCampos).each(function(){
        if (!($(this).val())){
            mRetorno = false;
            $(this).addClass("alert-danger");
        }
    });
    if (mRetorno){

        Swal.fire({
            toast: true,
            position: "top-end",
            icon: "success",
            title: "Espere la confirmación de envío del correo.",
            showConfirmButton: false,
            timer: 2200
        });

        document.FrmEnviarProgramacion.TipoGrabar.value = 'EnviarProgramacion';
        document.FrmEnviarProgramacion.TipoModificar.value = '<?php echo md5('JorEnviarProgramacion' . date('d')); ?>';
        var f = new FormData(document.getElementById('FrmEnviarProgramacion'));
        $.ajax({
            url: "disabonificacion.php",
            type: 'post',
            cache: false,
            data: f,
            dataType: "html",
            processData: false,
            contentType: false
        }).done(function(html) {
            if (html) {
                $("#BotsEnviarProgramacion").show();
                Swal.fire({ title: "Error", text: "No se pudo enviar a nomina", icon: "error", confirmButtonColor: '#2563eb' });
            } else {
                Swal.fire({
                    title: "Estado actualizado!",
                    text: 'Los datos fueron enviados.',
                    icon: "success",
                    confirmButtonColor: '#2563eb'
                });
                $("#ModalEnviarProgramacion").modal('hide');
            }
        });
    } else {
        $("#BotsEnviarProgramacion").show();
        Swal.fire({ title: "Info", text: "Los campos resaltados son obligatorios, o presentan algún inconveniente.", icon: "info", confirmButtonColor: '#2563eb' });
    }
}
function MostrarDivReportes(mIDElemento) {
    $("#ModalReportes").modal('show');
}
function CambioTipoReporte(Obj) {
    $("#DivFechasReporte").hide();
    if (Obj.value == 'TodosLosRegistros') {
        $("#DivFechasReporte").show();
    }
}
function EnviarReportes() {
    $("#FrmReportes").find("input:text,select,textarea").removeClass("alert-danger");
    mCampos="#TipoReporte";
	mRetorno=true;
    $("#FrmReportes " + mCampos).each(function(){
        if (!($(this).val())){
            mRetorno = false;
            $(this).addClass("alert-danger");
        }
    });

    Swal.fire({
          title: 'Generando Excel...',
          html: 'Por favor espere',
          allowOutsideClick: false,
          didOpen: () => {
            Swal.showLoading();
          }
    });

    if (mRetorno) {
        (async () => {
            try {
                /* 1. Construir URL y realizar petición */
                const url = "disabonificacion.php?TipoModificar=EnviarReportes&TipoGrabar=<?php echo md5('JorEnviarReportes' . date('d')); ?>" +
                    "&TipoReporte=" + $("#TipoReporte").val() + 
                    "&Fecha1=" + $("#Fecha1").val() + 
                    "&Fecha2=" + $("#Fecha2").val() +
                    "&FiltroEstadoReporte=" + $("#FiltroEstadoReporte").val() + 
                    "&FiltroSucursalReporte=" + $("#FiltroSucursalReporte").val();

                const response = await fetch(url);
                const raw_data = await response.json();

                if (!raw_data || raw_data.length === 0) {
                    throw new Error("No se recibieron datos del servidor.");
                }

                /* 2. Separar Configuración de los Datos */
                const mCampos = raw_data[0]; // Primer elemento: Metadatos
                raw_data.shift();            // Eliminar configuración, quedan solo registros
                
                // Definimos 'prez' para que el eval() tenga donde trabajar
                const prez = raw_data; 

                /* 3. Ejecutar el mapeo dinámico (Genera la variable 'rows') */
                // Esto ejecuta: rows = prez.map(row => ({ ... }));
                eval(mCampos['Campos']); 

                /* 4. Crear el libro de Excel */
                const worksheet = XLSX.utils.json_to_sheet(rows);

                /* 5. Aplicar formatos de columna (Fechas) */
                // Esto ejecuta los formatColumn definidos en PHP
                eval(mCampos['Formato']); 

                const workbook = XLSX.utils.book_new();
                XLSX.utils.book_append_sheet(workbook, worksheet, "Bonificaciones");

                /* 6. Descargar archivo */
                XLSX.writeFile(workbook, "Reporte_Bonificaciones.xlsx", {
                    compression: true
                });

                $("#BotsReportes").show();
                Swal.close();

                Swal.fire({
                    toast: true,
                    position: "top-end",
                    icon: "success",
                    title: "Reportes Generados",
                    showConfirmButton: false,
                    timer: 2200
                });

            } catch (error) {
                Swal.close();
                console.error(error);
                Swal.fire('Upss', 'No se pudo generar el reporte', 'error');
                $("#BotsReportes").show();
            }
        })();
    } else {
        $("#BotsReportes").show();
        Swal.fire({ title: "Error", text: "Los campos resaltados son obligatorios, o presentan algún inconveniente.", icon: "error", confirmButtonColor: '#2563eb' });
        
    }
}
function formatColumn(worksheet, col, fmt) {
    const range = XLSX.utils.decode_range(worksheet['!ref'])
    // note: range.s.r + 1 skips the header row
    for (let row = range.s.r + 1; row <= range.e.r; ++row) {
        const ref = XLSX.utils.encode_cell({
            c: col,
            r: row
        })
        if (worksheet[ref] && worksheet[ref].t === 'n') {
            worksheet[ref].z = fmt
        }
    }
}
function copyToClipboard(elemento) {
    const contenido = $(elemento).attr("href");
    navigator.clipboard.writeText(contenido)
    .then(() => {
        MostrarDatoObser('El texto fue copiado al portapapeles.');
    })
    .catch((error) => {
        console.error('Error al copiar el texto:', error);
    });
}


// Desplegar mensaje de observación al hacer clic en el botón de información
function monstrarDetallesEvento(headEvento) {
  // Encontramos el body que está inmediatamente después de esta cabecera en el DOM
  let bodyCard = headEvento.nextElementSibling;

  if (!bodyCard) return; // Validación de seguridad

  if (bodyCard.classList.contains("hidden")) {
    bodyCard.classList.remove("hidden");
    bodyCard.style.height = "0px";
    bodyCard.style.opacity = "0";
    
    gsap.to(bodyCard, {
        duration: 0.25,
        opacity: 1,
        height: "auto",
        ease: "power2.out"
    });
    
    headEvento.classList.remove("cardEventoRounded");
  } else {
    gsap.to(bodyCard, {
        duration: 0.25,
        opacity: 0,
        height: 0,
        ease: "power2.in",
        onComplete: function() {
            bodyCard.classList.add("hidden");
            headEvento.classList.add("cardEventoRounded");
        }
    });
  }
}

function eliminarDetalleEvento(elemento, idBonificacion) {
  let idDetalle = elemento.getAttribute("id");

  Swal.fire({
    title: "¿Estás seguro?",
    text: "El detalle del evento será eliminado permanentemente.",
    icon: "warning",
    showCancelButton: true,
    confirmButtonColor: "#dc2626",
    cancelButtonColor: "#64748b", 
    confirmButtonText: "Sí, borrar detalle",
    cancelButtonText: "Cancelar",
    reverseButtons: true 
  }).then((result) => {
    if (result.isConfirmed) {
                                          
        const data = { 
          'TipoGrabar': 'EliminarEvento',
          'TipoModificar': '<?php echo md5('JorEliminarEvento'.date('d'));?>',
          'IDEvento': idDetalle,
          'IDBonificacion': idBonificacion
        }

        $.ajax({
          url: 'disabonificacion.php?TipoModificar=<?php echo md5('JorSolicitarToken'.date('d'));?>',
          type: 'POST',
          dataType: 'json',
          cache: false,
          data: data,
          success: function(response){

            Swal.fire({
              title: "Eliminado!",
              text: "El detalle del evento ha sido eliminado correctamente.",
              icon: "success",
              confirmButtonColor: '#2563eb',
              confirmButtonText: "Aceptar",
              didClose: function() {
                window.location.reload();
              }
            });
            
          },
          error: function(response){
            Swal.fire({ title: "Error", text:'Error al borrar el detalle del evento', icon: "error", confirmButtonColor: '#2563eb' });
          }
        });
    }
  });

}

</script>
</head>
<body style="padding-top: 60px;" <?php if($_GET['DatoObser']){?>onLoad="MostrarDatoObser('<?php echo $_GET['DatoObser'];?>',true);"<?php }?>>

<div class="myAlert_top" id="DatoObser" style="z-index:1000000; display:<?php echo 'none';?>"></div>
<div class="container">
<nav class="navbar navbar-default navbar-fixed-top" role="navigation" id="NavMenu">
	<div class="navbar-header">
		<button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-ex6-collapse">
			<span class="sr-only">Desplegar navegación</span>
			<span class="icon-bar"></span>
			<span class="icon-bar"></span>
			<span class="icon-bar"></span>
		</button>
		<a class="navbar-brand" href="disabonificacion.php" title="Dirección Administrativa DISA">
            Bonificación Disa
        </a>
	</div>
	<!-- Collect the nav links, forms, and other content for toggling -->
	<div class="collapse navbar-collapse navbar-ex6-collapse">
        <form  method="get" enctype="multipart/form-data" name="FrmFiltro" id="FrmFiltro">
        <input name="Filtrar" type="hidden" id="Filtrar" value="1">
        <input name="MostrarRegistro" type="hidden" id="MostrarRegistro">
        <input name="EsNuevo" type="hidden" id="EsNuevo">
        <div class="filtros-style col-sm-9">
            <div class="col-sm-1 form-group" style="padding-right: 1px;padding-left: 1px;">
                <input type="text" id="FiltroIDSolicitud" name="FiltroIDSolicitud" class="form-control input-sm" value="<?php echo $_GET['FiltroIDSolicitud'];?>" placeholder="ID Solicitud">
            </div>
            <div class="col-sm-2 form-group" style="padding-right: 1px;padding-left: 1px">
                <input type="text" id="FiltroDocente" name="FiltroDocente" class="form-control input-sm" value="<?php echo $_GET['FiltroDocente'];?>" placeholder="Docente">
            </div>
            <div class="col-sm-3 form-group" style="padding-right: 1px;padding-left: 1px">
                <div class="col-sm-6 form-group" style="padding-right: 1px;padding-left: 1px">
                    <input type="text" id="FiltroFecha1" name="FiltroFecha1" class="form-control input-sm" value="<?php echo $_GET['FiltroFecha1'];?>" placeholder="FechaDesde">
                </div>
                <div class="col-sm-6 form-group" style="padding-right: 1px;padding-left: 1px">
                    <input type="text" id="FiltroFecha2" name="FiltroFecha2" class="form-control input-sm" value="<?php echo $_GET['FiltroFecha2'];?>" placeholder="FechaHasta">
                </div>
            </div>
            <div class="col-sm-4 form-group" style="padding-right: 5px;padding-left: 1px">
                <div class="col-sm-4 form-group" style="padding-right: 1px;padding-left: 1px">
                    <select name="FiltroTipoSolicitud" id="FiltroTipoSolicitud" class="form-control input-sm">
                        <option value="" selected>Modalidad</option>
                        <?php foreach ($mTipoSolicitud as $Valor){ ?>
                            <option value='<?php echo  $Valor;?>' <?php if($_GET['FiltroTipoSolicitud']== $Valor) echo 'selected';?>><?php echo  $Valor;?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="col-sm-4 form-group" style="padding-right: 1px;padding-left: 1px">
                    <input type="text" id="FiltroSucursal" name="FiltroSucursal" class="form-control input-sm" value="<?php echo $_GET['FiltroSucursal'];?>" placeholder="Sucursal">
                </div>
            </div>
        </div>

        <div class="col-sm-1 form-group botones-acomodar">
            <span class="input-group-btn" title="Filtrar datos">
                <button class="btn btn-default boton-estyle-in" type="button" onClick="submit();">
                    <span class="glyphicon glyphicon-search"></span>
                </button>
            </span>
            <span class="input-group-btn" title="Crear una Solicitud">
                <button class="btn btn-default boton-estyle-in" type="button" onClick="MostrarDivEditarSolicitud('Nuevo');">
                    <span class="glyphicon glyphicon-plus"></span>
                </button>
            </span><?php
            if($_GET['Crear']==md5('JorCrear'.date('d'))){?>
              <script>
                $(document).ready(function(){
                  MostrarDivEditarSolicitud('Nuevo');
                });
              </script><?php
            }?>

             <?php
            if($PuedeAdministrar){?>
                <span class="input-group-btn" title="Generar Reportes">
                    <button class="btn btn-default boton-estyle-in" type="button" onClick="MostrarDivReportes();">
                        <span class="glyphicon glyphicon-list-alt"></span>
                    </button>
                </span><?php
            }?>
            <span class="input-group-btn" title="Regresar">
                <a class="btn btn-default boton-estyle-in" type="button" href="../indexadmon.php">
               		<span class="glyphicon glyphicon-home"></span>
                </a>
            </span>
         </div>
      </form>
	</div>
</nav>

<?php
/************************************************************************************************************************************************
Filtrar las Solicitudes
************************************************************************************************************************************************/
if($_GET['Filtrar']==1 or (!($PuedeAdministrar or $PuedeRevisar or $PuedeConsultar))){

    if($PuedeAdministrar or $PuedeRevisar or $PuedeConsultar){
        $Filtrico = " WHERE Sol.IDBonificacion";
    }
    else{
        $Filtrico = " WHERE '".$_SESSION['Usuario']."' IN(Sol.DocDocente, Sol.Autoriza, Sol.Finaliza)";
    }

    //Si viene el FiltroIDSolicitud prevalece.
    if ($_GET['FiltroIDSolicitud']){
        $Filtrico = $Filtrico." AND FIND_IN_SET(Sol.IDBonificacion,'".$_GET['FiltroIDSolicitud']."')";
    }else{
        $Filtrico = $Filtrico." AND Sol.Borrada = 0";
    }
    if($_GET['FiltroDocente']){
        $Filtrico .= " AND (CONCAT_WS(' ', E.Nit_CCE, E.Nom, E.Apellido1, E.Apellido2) LIKE '%".$_GET['FiltroDocente']."%')";
    }
    //Defino el FiltroFechas
    if($_GET['FiltroFecha1'] or $_GET['FiltroFecha2']){
        if(!$_GET['FiltroFecha1']){
            $_GET['FiltroFecha1']=$_GET['FiltroFecha2'];
        }elseif(!$_GET['FiltroFecha2']){
            $_GET['FiltroFecha2']=$_GET['FiltroFecha1'];
        }
        $Filtrico = $Filtrico." AND LEFT(Sol.Fecha,10) BETWEEN '".DarFechaSQL($_GET['FiltroFecha1'])."' AND '".DarFechaSQL($_GET['FiltroFecha2'])."' ";
    }

    //Defino el FiltroEstado
    if($_GET['FiltroTipoSolicitud']){
        $Filtrico = $Filtrico." AND Sol.ModoTrabajo='".$_GET['FiltroTipoSolicitud']."' ";
    }
    //Defino el FiltroSucursal
    if($_GET['FiltroSucursal']){
        $Filtrico = $Filtrico." AND FIND_IN_SET(Sol.Sucursal,'".$_GET['FiltroSucursal']."')";
    }
    //Ejecuto el cQueri como tal.
    $QueriSol = "
            SELECT 
                Sol.IDBonificacion,
                Sol.Sucursal,
                Sol.DocDocente,
                Sol.FSolicitud,
                Sol.ModoTrabajo,
                Sol.TotalHoras,
                Sol.valorTotal,
                Sol.FAutoriza,
                Sol.FFinaliza,
                Sol.Rechazada,
                Sol.Revision,
                Sol.FRevision,
                Sol.Finaliza,
                IF(Sol.Rechazada=1,'Rechazada',IF(Sol.FFinaliza>0,'Finalizada',IF(Sol.FAutoriza>0,'En Proceso-Autorizada','Recibida'))) AS Estado,
                IF(CURDATE() <= DATE_ADD(Sol.FSolicitud, INTERVAL 7 DAY), 1, 0) AS Editable,

                -- Si es NULL (no hay eventos), te devuelve 0 gracias al IFNULL
                IFNULL(DD.CantidadEventos, 0) AS TotalEventos,
                
                E.Nom,
                E.Apellido1,
                E.Apellido2,
                EA.Nit_CCE AS Autoriza,
                ER.Nit_CCE AS Reviza,
                S.NomSucursal
            FROM solicitudes.disabonificaciones AS Sol
            JOIN novasoft.sucursal AS S
                ON Sol.Sucursal = S.sucursal
            JOIN recursos.emplea AS E
                ON Sol.DocDocente = E.Nit_CCE
            LEFT JOIN recursos.emplea AS EA
                ON EA.Nit_CCE = Sol.Autoriza
            LEFT JOIN recursos.emplea AS ER
                ON ER.Nit_CCE = Sol.Revision
            
            -- SUBCONSULTA: Cuenta los eventos activos por cada IDBonificacion
            LEFT JOIN (
                SELECT IDBonificacion, COUNT(IDBonificacionDetalle) AS CantidadEventos
                FROM solicitudes.disabonificacionesdetalle
                WHERE Borrada = 0
                GROUP BY IDBonificacion
            ) AS DD ON Sol.IDBonificacion = DD.IDBonificacion
            
            ".$Filtrico." ORDER BY Sol.IDBonificacion ASC";

    $ResultSol = $mysqli->query($QueriSol) or die(mysqli_error($mysqli));?>
    
	<div class="<?php echo "tableFixHead table-responsive";?>">
        <table class="table table-striped table-bordered small">
            <thead>
            <TR>
                <TH width="2%" title="IDBonificacion">ID</TH>
                <TH width="6%">N° Sucursal</TH>
                <TH width="8%">Documento</TH>
                <TH width="15%">Nombre Docente</TH>
                <TH width="10%">Total Horas Laboradas</TH>
                <TH width="10%">Fecha</TH>
                <TH width="8%">Acciones</TH>
            </TR>
            </thead>
            <tbody>
	<?php
        $i=0;
        while($RowSol = $ResultSol->fetch_assoc()){
        $i++;
    ?>
    <TR align=left>
        <TD><?php echo $RowSol['IDBonificacion'];?></TD>
        <TD><?php echo $RowSol['Sucursal']. " - ".$RowSol['NomSucursal'];?></TD>
        <TD><?php echo FormatearDocumento($RowSol['DocDocente']);?></TD>
        <TD><?php echo $RowSol['Nom']. " " .$RowSol['Apellido1']. " " .$RowSol['Apellido2'] ;?></TD>
        <TD ><?php echo $RowSol['TotalHoras'] > 1 ? $RowSol['TotalHoras'] . " horas" : $RowSol['TotalHoras'] . " hora";?></TD>
        <TD><?php echo FormatearFecha($RowSol['FSolicitud']);?> <span>| <?php echo $RowSol['TotalEventos'] > 1 ? $RowSol['TotalEventos'] . " Registros" : $RowSol['TotalEventos'] . " Registro"; ?></span></TD>
        <!-- <TD><?php echo FormatearFecha($RowSol['FSolicitud']). " | " .FormatearHora($RowSol['HoraIni']). " a " .FormatearHora($RowSol['HoraFin']);?></TD> -->
      <TD>
            <button class="btn btn-default boton-estyle-in" type="button" onClick="MostrarDivConsultarSolicitud(<?php echo $RowSol['IDBonificacion'];?>);" title="Ver Detalles.">
                <span class="glyphicon glyphicon-eye-open"></span>
            </button>

            <?php
                if(($PuedeAdministrar or $PuedeRevisar or $RowSol['DocDocente']==$_SESSION['Usuario']) and $RowSol['FAutoriza']<=0 and $RowSol['Editable'] and $RowSol['FFinaliza']<=0 and $RowSol['Rechazada']==0){//Solo el solicitante o los administradores pueden editar la solicitud
                    $PuedeEditar=1;//sirve para invocar la función con Java Script?>
                    <button class="btn btn-default boton-estyle-in" type="button" onClick="MostrarDivEditarSolicitud(<?php echo $RowSol['IDBonificacion'];?>);" title="Editar Solicitud">
                        <span class="glyphicon glyphicon-pencil"></span>
                    </button><?php
                }else{
                    $PuedeEditar=0;//sirve para invocar la función con Java Script
                    echo $RowSol['IDSolicitud'];
                }
            ?>

            <span id="DivAcciones">
                <?php
                    if(($PuedeAdministrar or $PuedeRevisar) and !($RowSol['FAutoriza']>0) and !($RowSol['FFinaliza']>0) and $RowSol['Rechazada']==0){?>
                        <button class="btn btn-default boton-estyle-in" type="button" onClick="MostrarDivAutorizacion(<?php echo $RowSol['IDBonificacion'];?>);" title="Autorizar desde coordinación">
                            <span class="glyphicon glyphicon-thumbs-up"></span>
                        </button>
                        <button class="btn btn-default boton-estyle-in" type="button" onClick="MostrarDivRechazar(<?php echo $RowSol['IDBonificacion'];?>);" title="Rechazar Solicitud">
                            <span class="glyphicon glyphicon-remove"></span>
                        </button>
                        <?php
                    }
                    if(($PuedeAdministrar or $PuedeRevisar) and $RowSol['FAutoriza']>0  and !$RowSol['FRevision']>0 and !($RowSol['FFinaliza']>0)){?>
                        <button class="btn btn-default boton-estyle-in" type="button" onClick="ReversarAutoriza(<?= $RowSol['IDBonificacion'] ?>, <?= $RowSol['Rechazada'] ?>);" title="Reversar concepto de Solicitud">
                            <span class="glyphicon glyphicon-repeat"></span>
                        </button>
                        <?php
                    }
                    if($PuedeAdministrar and $RowSol['FRevision']>0 and !($RowSol['FFinaliza']>0)){?>
                       <button class="btn btn-default boton-estyle-in" 
                                type="button" 
                                style="background-color: #38bdf8 !important; border-color: #38bdf8 !important; color: white !important;"
                                onClick="ReversarRevision(<?php echo $RowSol['IDBonificacion'];?>);" 
                                title="Reversar concepto revisión y aprobación">
                            <span class="glyphicon glyphicon-repeat"></span>
                        </button>
                        <?php
                    }
                    if($PuedeAdministrar and $RowSol['FAutoriza']>0  and !($RowSol['FRevision']>0) and $RowSol['Rechazada']==0){?>
                        <button class="btn btn-default boton-estyle-in" type="button" onClick="MostrarDivRevision(<?php echo $RowSol['IDBonificacion'];?>,'<?php echo $RowSol['TipoSolicitud'];?>');" title="Revisión y aprobación Investigación">
                            <span class="glyphicon glyphicon-share"></span>
                        </button><?php
                    }
                    if($PuedeAdministrar and !($RowSol['FFinaliza']>0) and $RowSol['FAutoriza']>0 and $RowSol['Rechazada']==0 and $RowSol['FRevision']>0){?>
                        <button class="btn btn-default boton-estyle-in" type="button" onClick="MostrarDivCierreSolicitud(<?php echo $RowSol['IDBonificacion'];?>);" title="Finalizar esta Solicitud Disa.">
                            <span class="glyphicon glyphicon-ok"></span>
                        </button><?php
                    }
                    
                ?>
            </span>
            <?php
                echo '<b '.($RowSol['Estado']=='Rechazada' ? 'style="color: red"' : '').'>'.$RowSol['Estado'].'</b>';
            ?>
        </TD>
    </TR><?php
	}//fin del while?>
    </tbody>
    </table>
	</div><?php
}
?>

<?php
/************************************************************************************************************************************************
Traer todas las Solicitudes
************************************************************************************************************************************************/

?>


</div>
<!-- VENTANA MODAL PARA SOLICITUD -->
<div class="modal fade" id="ModalEditarSolicitud" tabindex="-1" role="dialog" aria-labelledby="ModalEditarSolicitudTitle" aria-hidden="true">
    <div class="modal-dialog" style="width:60%;">
        <div class="modal-content">
            
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title titleModal">Crear | Editar Bonificación Docente</h4>
            </div>
            
            <div class="modal-body">
                <form method="post" enctype="multipart/form-data" name="FrmEditarSolicitud" id="FrmEditarSolicitud" class="row form-modal">
                    
                    <!-- Hidden -->
                    <input type="hidden" name="TipoGrabar" id="TipoGrabar">
                    <input type="hidden" name="TipoModificar" id="TipoModificar">
                    <input type="hidden" name="IDSolicitud" id="IDSolicitud">
                    <input type="hidden" name="numeroEventos" id="numeroEventos">
                    
                    <div class="headder__documentos">
                        <div class="col-sm-6 form-group">
                            <label>Documento Docente</label>
                            <?php 
                                if($PuedeAdministrar || $PuedeRevisar){?>
                                    <input type="text" name="DocResponsable" id="DocResponsable" class="form-control"><?php
                                }else{?>
                                    <input type="text" name="DocResponsable" id="DocResponsable" class="form-control" readonly><?php
                                }
                            ?>
                        </div>

                        <div class="col-sm-6 form-group">
                            <label>Sucursal</label>
                            <input type="text" name="Colegio" id="Colegio" class="form-control">
                        </div>
                    </div>
                    
                    <div class="body__documentos">
                        <div class="descripcion__modal">
                           <p>Resgitros</p>
                           <p class="num__eventos" id="NumEventos">1 evento</p>
                        </div>

                        <div class="inputs__modal">
                           <input type="hidden" name="idDetalle1" id="idDetalle1">                            
                           <div class="">
                              <label>Fecha</label>
                              <input type="date" name="FechaClase1" id="FechaClase1" class="form-control" onChange="EscucharCamposFechas('FechaClase1');">
                           </div>
                           <div class="">
                              <label>Modalidad</label>
                              <select name="Modalidad1" id="Modalidad1" class="form-control">
                                 <?php foreach ($mTipoSolicitud as $Valor){ ?>
                                 <option value='<?php echo  $Valor;?>'><?php echo  $Valor;?></option>
                                  <?php } ?>
                              </select>
                           </div>
                           <div class="">
                              <label>Hora Inicio</label>
                              <input type="time" name="HoraInicio1" id="HoraInicio1" class="form-control" onChange="EscucharCamposCrearEditar('general', 'HoraInicio1', 'HoraFinal1', 'TotalHoras1');">
                           </div>
                           <div class="">
                              <label>Hora Final</label>
                              <input type="time" name="HoraFinal1" id="HoraFinal1" class="form-control" onChange="EscucharCamposCrearEditar('general', 'HoraInicio1', 'HoraFinal1', 'TotalHoras1');">
                           </div>

                           <div class="">
                              <label>Total Horas</label>
                              <input type="text" name="TotalHoras1" id="TotalHoras1" class="form-control" readonly>
                           </div>
                           
                           <div class="descripcion__evento">
                              <label>Descripción De la clase</label>
                              <textarea name="DescripcionClase1" id="DescripcionClase1" rows="2" maxlength="200" class="form-control"></textarea>
                           </div>
                        </div>
                    </div>

                    <div id="eventos__registrados">
                    </div>

                    <div id="bntAddEventos" class="hidden" onclick="AgregarCuadroDeEventos()">
                      <div class="agregar__otro__evento">Agregar otro evento</div>                        
                    </div>
                      
                    <div id="contadorHoras" class="total__horasAcumuladas">
                        <p>Total horas acumuladas</p>
                        <p id="TotalHorasAcumuladas">0.0 h</p>
                    </div>

                </form>
            </div>
            
            <div class="modal-footer">
                <button type="button" class="bottonBase bottonCancelacion" data-dismiss="modal">Cancelar</button>
                <button type="button" class="bottonBase bottonConfirmacion" onclick="EnviarEditarSolicitud();">Guardar</button>
            </div>
        </div>
    </div>
</div>

<!-- VENTANA MODAL PARA CONSULTAR LA SOLICITUD-->
<div class="<?php echo "modal fade";?>" id="ModalConsultarSolicitud" tabindex="-1" role="dialog" aria-labelledby="ModalConsultarSolicitudTitle" aria-hidden="true">
    <div class="modal-dialog" style="width:85%;">
    	<!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title titleModal" id="DivAsuntoConsultarSolicitud">Detalles de bonificación</h4>
            </div>
            
            <div class="modal-body row container__detalles" id="DivBodyConsultarSolicitud">
            </div>

            <div class="modal-footer" id="DivBotsConsultarSolicitudes">
                <div class="form-group">
                    <button type="button" class=" bottonBase bottonCancelacion" data-dismiss="modal">Cerrar</button>
                    <button type="button" class=" bottonBase  bottonConfirmacion" onClick="Imprimir('DivBodyConsultarSolicitud');">Imprimir</button>
                </div>
            </div>

		</div>
	</div>
</div>

<!-- VENTANA MODAL AUTORIZACIÓN DE SOLICITUD-->
<div class="<?php echo "modal fade"; ?>" id="ModalAutorizacion" tabindex="-1" role="dialog" aria-labelledby="ModalAutorizacionTitle" aria-hidden="true">
    <div class="modal-dialog" style="width:90%;">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title titleModal">Autorizar Solicitud</h4>
            </div>
            <div class="modal-body row">
                <div id="DivConsultarSolicitudAutorizacion"></div>
                <form method="post" enctype="multipart/form-data" name="FrmAutorizacion" id="FrmAutorizacion">
                    <input name="TipoGrabar" type="hidden" id="TipoGrabar">
                    <input name="TipoModificar" type="hidden" id="TipoModificar">
                    <input name="IDSolicitudAutorizar" type="hidden" id="IDSolicitudAutorizar">

                    <div class="form-group col-sm-12">
                        <label style="color: green">
                            Observaciones al momento de autorizar
                        </label>
                        <textarea name="ObsAutoriza" id="ObsAutoriza" class="form-control" rows="1" maxlength="300"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer footer__detalles" id="DivBotsAutorizacion">
                <button type="button" class="bottonBase bottonCancelacion" data-dismiss="modal">Cancelar</button>
                <button type="button" class="bottonBase bottonConfirmacion" onClick="EnviarAutorizacion();">Aceptar</button>
            </div>
        </div>
    </div>
</div>

<!-- VENTANA MODAL RECHAZAR SOLICITUD-->
<div class="<?php echo "modal fade"; ?>" id="ModalRechazar" tabindex="-1" role="dialog" aria-labelledby="ModalRechazarTitle" aria-hidden="true">
    <div class="modal-dialog" style="width:90%;">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title titleModal">Rechazar Solicitud</h4>
            </div>
            <div class="modal-body row">
                <div id="DivConsultarSolicitudRechazar"></div>
                <form method="post" enctype="multipart/form-data" name="FrmRechazar" id="FrmRechazar">
                    <input name="TipoGrabar" type="hidden" id="TipoGrabar">
                    <input name="TipoModificar" type="hidden" id="TipoModificar">
                    <input name="IDSolicitudRechazar" type="hidden" id="IDSolicitudRechazar">
                    <div class="form-group col-sm-12">
                        <label class="label-xsmall">Observaciones al momento de <b style="color: red">RECHAZAR</b></label>
                        <textarea name="ObsRechazar" id="ObsRechazar" class="form-control" rows="2" maxlength="300"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer" id="DivBotsRechazar">
                <button type="button" class="bottonBase bottonCancelacion" data-dismiss="modal">Cancelar</button>
                <button type="button" class="bottonBase bottonConfirmacion" onClick="EnviarRechazar();">Grabar</button>
            </div>
        </div>
    </div>
</div>

<!-- VENTANA MODAL REVISION Y APROBACION -->
<div class="<?php echo "modal fade"; ?>" id="ModalFirmaResponsable" tabindex="-1" role="dialog" aria-labelledby="ModalFirmaResponsableTitle" aria-hidden="true" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog" style="width:90%;">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" id="cerrarAprobacion" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title titleModal">Revisión y aprobación</h4>
            </div>
            <div class="modal-body row">
                <div id="DivConsultarFirmaResponsable"></div>
                <form method="post" enctype="multipart/form-data" name="FrmFirmaResponsable" id="FrmFirmaResponsable">
                    <input name="TipoGrabar" type="hidden" id="TipoGrabar">
                    <input name="TipoModificar" type="hidden" id="TipoModificar">
                    <input name="IDRevision" type="hidden" id="IDRevision">
                    <input name="InputTotalHoras" type="hidden" id="InputTotalHoras">

                    <div class="col-sm-2 form-group">
                        <label>Valor de la hora</label>
                        <input type="number" name="ValorHora" id="ValorHora" class="form-control" min="0" value="19000" onChange="EscucharCamposCrearEditar('admin', '', '', '', '', '');">
                    </div>

                    <div class="col-sm-2 form-group">
                        <label>Valor Total</label>
                        <input type="number" name="ValorTotal" id="ValorTotal" class="form-control" min="0" readonly>
                    </div>

                    <div class="form-group col-sm-8">
                        <label>Visto Del Lider de Investigacion</label>
                        <textarea name="ObsRevision" id="ObsRevision" class="form-control" rows="1" maxlength="300"></textarea>
                    </div>

                </form>
            </div>
            <div class="modal-footer" id="DivBotsFirmaResponsable">
                <button type="button" class="bottonBase bottonCancelacion" id="cerrarAprobacionUnder" data-dismiss="modal">Cancelar</button>
                <button type="button" class="bottonBase bottonConfirmacion" id="BotAceptarFirmaResponsable" onClick="EnviarRevision();">Aceptar</button>
            </div>
        </div>
    </div>
</div>

<!-- VENTANA MODAL CIERRE SOLICITUD-->
<div class="<?php echo "modal fade"; ?>" id="ModalCierreSolicitud" tabindex="-1" role="dialog" aria-labelledby="ModalCierreSolicitudTitle" aria-hidden="true">
    <div class="modal-dialog" style="width:90%;">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title titleModal">Finalizar La Solicitud</h4>
            </div>
            <div class="modal-body row">
                <div  id="DivConsultarSolicitudCierre"></div>
                <form method="post" enctype="multipart/form-data" name="FrmCierreSolicitud" id="FrmCierreSolicitud">
                    <input name="TipoGrabar" type="hidden" id="TipoGrabar">
                    <input name="TipoModificar" type="hidden" id="TipoModificar">
                    <input name="IDSolicitudFinaliza" type="hidden" id="IDSolicitudFinaliza">
                    <div class="form-group col-sm-12">
                        <label class="">Observaciones al finalizar</label>
                        <textarea name="ObsFinalizaSolicitud" id="ObsFinalizaSolicitud" class="form-control" rows="1" maxlength="300"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer" id="DivBotsCierreSolicitud">
                <button type="button" class="bottonBase bottonCancelacion" data-dismiss="modal">Cancelar</button>
                <button type="button" class="bottonBase bottonConfirmacion" id="BotAceptarCierreSolicitud" onClick="EnviarCierreSolicitud();">Aceptar</button>
            </div>
        </div>
    </div>
</div>

<!-- VENTANA MODAL PARA ENVIAR PROGRAMACIÓN-->
<div class="<?php echo "modal fade"; ?>" id="ModalEnviarProgramacion" tabindex="-1" role="dialog" aria-labelledby="ModalEnviarProgramacionTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable" role="document" style="width:98%">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title titleModal" id="ModalEnviarProgramacionTitle"><b>Enviar A Nomina</b></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body row">
                <form method="post" enctype="multipart/form-data" class="form_validar" name="FrmEnviarProgramacion" id="FrmEnviarProgramacion" autocomplete="off" target="_blank">
                    <input name="TipoGrabar" type="hidden" id="TipoGrabar">
                    <input name="TipoModificar" type="hidden" id="TipoModificar">
                    <div class="col-sm-2 form-group">
                        <label class="label-xsmall">Fecha Inicial</label>
                        <input type="text" name="Fecha1Programacion" id="Fecha1Programacion" class="form-control" maxlength="10" onChange="ValidarFecha(this);" onBlur="ValidarFecha(this);">
                    </div>
                    <div class="col-sm-2 form-group">
                        <label class="label-xsmall">Fecha Final</label>
                        <input type="text" name="Fecha2Programacion" id="Fecha2Programacion" class="form-control" maxlength="10" onChange="ValidarFecha(this);" onBlur="ValidarFecha(this);">
                    </div>
                    <div class="col-sm-8 form-group">
                        <label class="label-xsmall">Copiar mensaje a:</label>
                        <input type="text" id="CorreosCopiaProgramacion" name="CorreosCopiaProgramacion" class="form-control input-sm" placeholder="Correos Copia Programacion">
                    </div>
                    <div class="clearfix"></div>
                </form>
            </div>
            <div class="modal-footer" id="BotsEnviarProgramacion">
                <input type="button" class="bottonBase bottonConfirmacion" onClick="EnviarEnviarProgramacion();" value="Aceptar">
                <button type="button" class="bottonBase bottonCancelacion" data-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<!-- VENTANA MODAL REPORTES-->
<div class="<?php echo "modal fade"; ?>" id="ModalReportes" tabindex="-1" role="dialog" aria-labelledby="ModalReportesTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable" role="document" style="width:98%">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title titleModal" id="ModalReportesTitle"><b>Consulta Reportes</b></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body row">
                <form method="post" enctype="multipart/form-data" class="form_validar" name="FrmReportes" id="FrmReportes" autocomplete="off" target="_blank">
                    <input name="TipoGrabar" type="hidden" id="TipoGrabar">
                    <input name="TipoModificar" type="hidden" id="TipoModificar">
                    <div class="col-sm-3 form-group">
                        <label class="label-xsmall">Tipo Reporte</label>
                        <select name="TipoReporte" class="form-control" id="TipoReporte" onChange="CambioTipoReporte(this);">
                            <option value="">...</option>
                            <option value="TodosLosRegistros">Todos los registros</option>
                            <option value="Acumulados">Total Acumulados</option>
                        </select>
                    </div>
                    <div class="col-sm-2 form-group">
                        <label class="label-xsmall">Fecha Inicial</label>
                        <input type="text" name="Fecha1" id="Fecha1" class="form-control" maxlength="10" onChange="ValidarFecha(this);" onBlur="ValidarFecha(this);">
                    </div>
                    <div class="col-sm-2 form-group">
                        <label class="label-xsmall">Fecha Final</label>
                        <input type="text" name="Fecha2" id="Fecha2" class="form-control" maxlength="10" onChange="ValidarFecha(this);" onBlur="ValidarFecha(this);">
                    </div>
                    <div class="col-sm-2 form-group">
                        <label class="label-xsmall">Estado</label>
                        <select name="FiltroEstadoReporte" id="FiltroEstadoReporte" class="form-control input-sm">
                            <option value="" selected>Estado</option>
                            <?php foreach ($mEstado as $Clave => $Valor){ ?>
                                <option value='<?php echo $Clave;?>'><?php echo $Valor;?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="col-sm-2 form-group">
                        <label class="label-xsmall">Sucursal</label>
                        <input type="text" id="FiltroSucursalReporte" name="FiltroSucursalReporte" class="form-control input-sm" placeholder="Sucursal">
                    </div>
                    <div class="clearfix"></div>
                </form>
            </div>
            <div class="modal-footer" id="BotsReportes">
                <input type="button" class="bottonBase bottonConfirmacion" onClick="EnviarReportes();" value="Aceptar">
                <button type="button" class="bottonBase bottonCancelacion"data-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

</body>
</html><?php
mysqli_close($mysqli);
?>