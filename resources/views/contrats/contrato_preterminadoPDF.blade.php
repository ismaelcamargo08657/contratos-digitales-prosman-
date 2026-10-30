<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 0.95rem;
            line-height: 1.5;
            color: #333;
            margin: 0;
            padding: 15px 25px;
            word-wrap: break-word;
        }
        .contract-content {
            text-align: justify;
        }
        .contract-content p {
            margin: 0 0 10px 0;
        }
        .text-center {
            text-align: center;
        }
        .fw-bold {
            font-weight: bold;
        }
        .text-uppercase {
            text-transform: uppercase;
        }
        .text-dark {
            color: #000;
        }
        .text-muted {
            color: #6c757d;
        }
        h3 {
            font-size: 1.25rem;
            line-height: 1.6;
            margin-bottom: 25px;
        }
        h5 {
            font-size: 1rem;
            margin-top: 20px;
            margin-bottom: 10px;
        }
        .table-eval {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0;
            text-align: center;
        }
        .table-eval th, .table-eval td {
            border: 1px solid #333;
            padding: 6px 8px;
            vertical-align: middle;
        }
        .table-eval thead {
            background-color: #f8f9fa;
        }
        .signatures-table {
            width: 100%;
            margin-top: 30px;
            margin-bottom: 30px;
            border-collapse: separate;
            border-spacing: 20px 0;
        }
        .signature-box {
            width: 45%;
            text-align: center;
            padding: 15px;
            border: 1px solid #dee2e6;
            border-radius: 5px;
            background-color: #f8f9fa;
            vertical-align: bottom;
        }
        .adendum-box {
            margin-top: 30px;
            padding-top: 15px;
            border-top: 1px solid #dee2e6;
            text-align: justify;
        }
    </style>
</head>
<body>

    <div class="WordSection1">

        <!-- Encabezado Logo (Tabla correctamente cerrada) -->
        <table width="100%" style="border-bottom: 1px solid #333; padding-bottom: 10px; margin-bottom: 20px;">
            <tr>
                <td width="20%" align="left" valign="middle">
                    <img src="{{ public_path('img/logo1.png') }}" alt="Logo" style="height: 60px;">
                </td>
                <td width="80%"></td>
            </tr>
        </table>

        <!-- Encabezado / Título Principal -->
        <div class="text-center">
            <h3 class="fw-bold text-uppercase">
                CONTRATO INDIVIDUAL DE TRABAJO POR OBRA DETERMINADA
            </h3>
        </div>

        <!-- Cuerpo del Contrato -->
        <div class="contract-content">

            <p>
                CONTRATO INDIVIDUAL DE TRABAJO POR TIEMPO DETERMINADO, QUE CELEBRAN POR UNA PARTE “SERVICIOS E
                INSUMOS PROSMAN, S.A. DE C.V.”, EMPRESA DEDICADA A LA PRESTACIÓN DE SERVICIOS ESPECIALIZADOS,
                REPRESENTADA EN ESTE ACTO POR LA C. JANETT FLORES ESPINOSA, EN SU CARÁCTER DE ADMINISTRADOR
                ÚNICO, A QUIEN EN LO SUCESIVO SE LE DENOMINARÁ “LA EMPRESA”, Y POR LA OTRA EL/LA C.
                <span style="color: #ee0000" id="nombreTrabajador">{{ mb_strtoupper($nombreCompleto, 'UTF-8') }}</span>, QUIEN COMPARECE POR SU PROPIO DERECHO Y A QUIEN EN
                LO SUCESIVO SE LE DENOMINARÁ “EL/LA TRABAJADOR/A”, AL TENOR DE LAS SIGUIENTES DECLARACIONES Y
                CLÁUSULAS.
            </p>

            <h5 class="fw-bold text-dark">DECLARACIONES</h5>

            <p>“LA EMPRESA” declara lo siguiente:</p>

            <p>
                I. Que es una moral de nacionalidad mexicana, legalmente constituida conforme a las leyes de los
                Estados Unidos Mexicanos.<br>
                II. Que la C. JANETT FLORES ESPINOSA, en su carácter de Administrador Único de “SERVICIOS E
                INSUMOS PROSMAN S.A. DE C.V.”, acredita su personalidad con el documento idóneo, mismo que se adjunta al
                presente instrumento, manifestando bajo protesta de decir verdad que cuenta con las facultades para
                obligar a su representada en los términos del contenido de este acto jurídico, mismas que no le han sido
                modificadas, restringidas ni revocadas en forma alguna.<br>
                III. Que tiene su domicilio ubicado AVENIDA 9 ORIENTE NÚMERO 811 INTERIOR “A”, COLONIA BARRIO DE
                ANALCO, PUEBLA, PUEBLA, C.P. 72500.
            </p>

            <p>“EL TRABAJADOR” declara lo siguiente:</p>

            <p>
                I. Que es una persona física en pleno ejercicio de sus derechos y legalmente capacitada para
                celebrar este contrato, de nacionalidad mexicana, estado civil <b>{{ $estado_civil }}</b>, con edad de <b><span style="color: #ee0000" id="edad"> {{ $Fecha_Nacimiento }} </span></b> años, a la fecha de firma
                del presente contrato, género <b><span style="color: #ee0000" id="genero"> {{ $Sexo }} </span></b> con Clave Única de Registro de Población <b><span style="color: #ee0000" id="curp"> {{ $curp }}</span></b>, con
                domicilio particular en <b><span style="color: #ee0000" id="domicilio"> {{ $domicilio }}</span></b> y con Registro Federal de Contribuyentes <b><span style="color: #ee0000" id="rfc"> {{ $rfc }}</span></b><span style="color: #ee0000">.</span>.<br>
                II. Declara bajo protesta de decir verdad a la fecha de firma del presente Contrato, su
                condición física no presenta enfermedad, lesión, padecimiento o cualquier otra circunstancia de salud que le dificulte,
                imposibilite o represente un riesgo para realizar las actividades físicas demandadas por el puesto; así mismo se obliga a
                presentar y entregar el cuestionario médico que le sea proporcionado, a partir de su contratación y que en caso de
                que la información proporcionada, ya sea en esta cláusula o en el cuestionario médico, resulte ser falsa, inexacta
                o se oculte dolosamente cualquier padecimiento o limitación relevante, se configurará una causa de rescisión
                de la relación laboral sin responsabilidad para LA EMPRESA.<br>
                III. “EL/LA TRABAJADOR/A”, declara que no padece ninguna enfermedad contagiosa, crónica,
                degenerativa o en fase terminal, ni consume bebidas alcohólicas, narcóticos o de cualquier otro tipo de droga o
                enervante conforme al “Anexo IV Cuestionario Medico”.<br>
                IV. Que cuenta con la capacidad física y aptitudes necesarias para desempeñar las funciones
                laborales materia del presente contrato.<br>
                V. Estar de acuerdo en desempeñar su actividad e implicaciones, conforme a las condiciones
                establecidas en este contrato y en el reglamento interno de trabajo manifestando el libre y pleno consentimiento que
                se expresa en este acto.<br>
                VI. Que en caso de que tenga crédito INFONAVIT, FOVISSSTE, FONACOT entre otros, estará obligado
                a darle aviso al patrón y en caso contrario el patrón a partir de la notificación de adeudo podrá proceder a
                descontar vía nomina dicho monto, sin previo aviso bajo su completa responsabilidad.<br>
                VII. Así mismo en este acto, designa como beneficiario al C. <b><span style="color: #ee0000" id="beneficiario"> {{ $beneficiario }}</span></b>
                para dar cumplimiento a lo que refiere el artículo 501 de la Ley Federal del Trabajo.
            </p>

            <p>“LAS PARTES” declaran lo siguiente:</p>

            <p>
                Que en la elaboración y suscripción el presente contrato no existió, error, violencia o vicios
                del consentimiento alguno, y que las condiciones establecidas en el mismo han sido negociadas de común acuerdo conforme a lo
                establecido por la Ley Federal del Trabajo, sin que exista renuncia alguna a los derechos y obligaciones que establece tal
                ordenamiento, atendiendo a lo manifestado por ambas partes, así como a lo dispuesto por los artículos 20, 24, 25 y demás
                relativos de la Ley Federal del trabajo, que es voluntad de estas celebrar el presente CONTRATO INDIVIDUAL DE TRABAJO POR TIEMPO
                DETERMINADO, al tenor de las siguientes:
            </p>

            <h5 class="fw-bold text-dark">CLÁUSULAS</h5>

            <p>
                <b>PRIMERA. OBJETO DEL CONTRATO</b><br>
                “LA EMPRESA”, SERVICIOS E INSUMOS PROSMAN, S.A. DE C.V., es una persona moral legalmente
                constituida conforme a las leyes mexicanas, cuya actividad principal consiste en la prestación de servicios
                especializados de limpieza y mantenimiento integral, con la finalidad de cumplir con los estándares de calidad, higiene,
                desinfección y conservación exigidos por sus clientes, en estricto apego a las normas oficiales aplicables.<br>
                En virtud de ello, “EL/LA TRABAJADOR/A” se obliga a prestar sus servicios personales
                subordinados a favor de “LA EMPRESA”, desempeñando funciones relacionadas con la limpieza, desinfección y mantenimiento de
                áreas, superficies, equipos y objetos, en las instalaciones del cliente designado por “LA EMPRESA” o en cualquier
                otro centro de trabajo donde se requieran sus servicios.<br>
                Las actividades a realizar comprenden, de manera enunciativa mas no limitativa, las siguientes:<br>
                a) Limpieza general de áreas operativas, administrativas, sanitarias y comunes.<br>
                b) Eliminación de suciedad, residuos o materiales contaminantes de pisos, muros, mobiliario,
                equipos, herramientas y demás superficies.<br>
                c) Limpieza profunda y periódica mediante el uso de productos y químicos de higiene autorizados
                por “LA EMPRESA”, observando en todo momento las medidas de seguridad correspondientes.<br>
                d) Encerado, pulido, abrillantado o lustrado de pisos, cristales, espejos, escaparates, muebles,
                exhibidores, mostradores, alfombras, felpudos y demás objetos asignados.<br>
                e) Limpieza y mantenimiento preventivo de aparatos electrónicos, luminarias, ventiladores,
                equipos eléctricos y otros objetos que formen parte de las áreas de servicio.<br>
                f) Aplicación de técnicas de limpieza y desinfección conforme a los procedimientos operativos y
                estándares de calidad determinados por “LA EMPRESA” y por “EL CLIENTE”.<br>
                Asimismo, “EL/LA TRABAJADOR/A” entiende y acepta que dichas actividades son propias del puesto
                que ocupa, pudiendo ser asignadas dentro de cualquiera de las áreas operativas del cliente, de acuerdo con las
                necesidades del servicio, siempre que ello no implique disminución de salario ni cambio de categoría contrarios a la Ley Federal
                del Trabajo.<br>
                “EL/LA TRABAJADOR/A” se obliga a ejecutar las tareas encomendadas con diligencia, eficiencia,
                responsabilidad y cuidado, siguiendo en todo momento las instrucciones del supervisor designado por “LA EMPRESA” y
                observando las medidas de seguridad, higiene y salud establecidas en el centro de trabajo, así como las normas internas y
                políticas operativas aplicables en el “Anexo I. Perfil del Puesto y Operación del Servicio”
            </p>

            <p>
                <b>SEGUNDA. CONDICIONES DE EJECUCIÓN DE LA PRESTACIÓN DEL SERVICIO.</b><br>
                “EL/LA TRABAJADOR/A” se obliga a prestar a “LA EMPRESA” un servicio personal y subordinado, bajo
                su dirección, supervisión y control, desempeñando el puesto de Auxiliar de Limpieza, con manejo de químicos,
                exclusivamente para la ejecución del servicio específico, determinado y temporal en las instalaciones que el cliente designe,
                derivado del contrato de prestación de servicios celebrado por “LA EMPRESA” para dicho proyecto, descritas en el “Anexo I. Perfil del
                Puesto y Operación del Servicio”<br>
                Así como todas aquellas labores conexas, complementarias o relacionadas que le sean
                encomendadas, siempre que sean compatibles con su categoría, conocimientos, habilidades y aptitudes, y no impliquen disminución
                salarial, cambio de puesto o condiciones menos favorables a las pactadas.<br>
                El desempeño de las funciones deberá realizarse en las instalaciones que el cliente designe o en
                cualquier otro centro de trabajo donde “LA EMPRESA” preste sus servicios, de conformidad con las necesidades operativas y
                contractuales del servicio especializado.<br>
                Durante la prestación del servicio, “EL/LA TRABAJADOR/A” se compromete a:<br>
                a) Ejecutar sus labores con la debida diligencia, disciplina, puntualidad y responsabilidad.<br>
                b) Cumplir con las instrucciones que le sean impartidas por los supervisores, coordinadores o
                representantes de “LA EMPRESA”.<br>
                c) Observar en todo momento las normas internas, políticas de seguridad, higiene y conducta
                establecidas por “LA EMPRESA” y por “EL CLIENTE”.<br>
                d) Colaborar con el personal designado por “LA EMPRESA” para garantizar la calidad, continuidad
                y eficiencia del servicio.<br>
                Asimismo, “EL/LA TRABAJADOR/A” reconoce que su relación laboral se mantiene exclusivamente con
                “LA EMPRESA”, sin que por ello se genere vínculo alguno de subordinación, dependencia o responsabilidad directa con
                “EL CLIENTE”, en términos de los artículos 12, 13 y 15-D de la Ley Federal del Trabajo y “Anexo I. Perfil del Puesto y
                Operación del Servicio”, relativos a la prestación de servicios especializados.
            </p>

            <p>
                <b>TERCERA. LUGAR DE PRESTACIÓN, FUNCIONES Y JORNADA LABORAL</b><br>
                “EL/LA TRABAJADOR/A” se obliga a prestar sus servicios personales en las instalaciones del
                CLIENTE, o en cualquier otro centro de trabajo donde “LA EMPRESA” preste sus servicios especializados, conforme a las necesidades
                operativas que ésta determine.<br>
                El desempeño de sus funciones se realizará de acuerdo con lo establecido en el “Anexo I. Perfil
                del Puesto y Operación del Servicio” y Anexo V “Reglamento Interior del Trabajo”, los cuales forman parte integrante del
                presente contrato y que “EL/LA TRABAJADOR/A” declara conocer y aceptar en su totalidad, obligándose a cumplir con lo dispuesto
                en ellos desde el momento de la firma del presente instrumento.<br>
                Asimismo, “EL/LA TRABAJADOR/A” se adhiere al ejercicio de todas las funciones inherentes y
                conexas al puesto que desempeña, así como aquellas que se deriven de la naturaleza de su trabajo y resulten
                indispensables para la correcta ejecución del servicio, entendiéndose que las actividades descritas son enunciativas, mas no limitativas,
                pudiendo ser ampliadas o modificadas conforme a las necesidades del servicio, siempre que sean compatibles con su
                capacidad, conocimientos y aptitudes, y sin afectar las condiciones esenciales de su relación laboral.
            </p>

            <p>
                “EL/LA TRABAJADOR/A” reconoce expresamente el derecho de “LA EMPRESA” para determinar, organizar
                y modificar, cuando así lo requiera el servicio, la jornada de trabajo, horarios, turnos o distribución de labores,
                según las necesidades del “EL CLIENTE”, siempre dentro de los límites que establece la Ley Federal del Trabajo.<br>
                Por tanto, se obliga a acatar las instrucciones, lineamientos y disposiciones operativas
                emitidas por “LA EMPRESA”, relacionadas con la actividad principal y con la correcta ejecución del servicio especializado, dentro del
                horario y jornada laboral que le sean asignados.
            </p>

            <p>
                <b>CUARTA. ACUERDO DE VOLUNTAD PARA CELEBRAR CONTRATO POR OBRA DETERMINADO AL 31 DE DICIEMBRE DE 2026.</b><br>
                “EL/LA TRABAJADOR/A” manifiesta de manera expresa, libre, informada y voluntaria su
                consentimiento para celebrar un Contrato por Obra y Tiempo Determinado, de conformidad con lo dispuesto por los artículos 36, 37, 39 y 53
                fracción II de la Ley Federal del Trabajo, en virtud de las necesidades temporales, específicas y objetivamente justificadas
                del servicio de limpieza especializada que presta “LA EMPRESA”.<br>
                “LAS PARTES”, de manera libre, expresa y voluntaria, acuerdan establecer como fecha de
                vencimiento del presente contrato el 31 de diciembre de 2026, atendiendo a que en dicha fecha concluye la vigencia del contrato de
                prestación de servicios especializados de limpieza celebrado entre “LA EMPRESA” y su cliente, al cual se encuentra
                asignado “EL/LA TRABAJADOR/A”.<br>
                Durante la vigencia del presente contrato, “EL/LA TRABAJADOR/A” se obliga a prestar sus
                servicios personales subordinados como Auxiliar de Limpieza, desempeñando las funciones propias del puesto conforme a los
                procedimientos, protocolos técnicos, estándares de calidad, medidas de seguridad e higiene y lineamientos operativos establecidos por
                “LA EMPRESA”.<br>
                “LA EMPRESA” proporcionará a “EL/LA TRABAJADOR/A” las herramientas, insumos, equipos, productos,
                materiales y condiciones necesarias para la adecuada ejecución de sus labores, al tratarse de una relación
                laboral determinada cuya finalidad es exclusivamente la prestación efectiva del servicio durante el plazo convenido.<br>
                Durante el tiempo de vigencia del contrato, “LA EMPRESA” podrá llevar a cabo mecanismos internos
                de supervisión, control y seguimiento operativo, con el objeto de verificar el adecuado cumplimiento de las obligaciones
                laborales, la observancia de los protocolos de higiene, el uso correcto de herramientas y equipos, así como el cumplimiento de
                las normas internas de trabajo, sin que dichos mecanismos constituyan evaluación para efectos de permanencia laboral.<br>
                El presente contrato concluirá automáticamente y sin necesidad de aviso previo al vencimiento
                del plazo pactado o a la conclusión de la obra o servicio que le da origen, conforme a lo dispuesto por el artículo 53 fracción II
                de la Ley Federal del Trabajo, sin responsabilidad para “LA EMPRESA”, salvo el pago de las prestaciones proporcionales que
                correspondan.<br>
                Lo anterior es independiente de la facultad de “LA EMPRESA” para rescindir la relación laboral
                en cualquier momento, durante la vigencia del contrato, cuando se actualice alguna de las causas previstas en el artículo 47 de
                la Ley Federal del Trabajo, observando el procedimiento legal aplicable.<br>
                La celebración del presente contrato no genera expectativa de contratación por tiempo
                indeterminado, ni implica obligación alguna para “LA EMPRESA” de renovar o prorrogar la relación laboral una vez concluido el plazo pactado.
            </p>

            <p>
                <b>QUINTA. DURACIÓN DEL CONTRATO.</b> El presente contrato se celebra por obra y tiempo determinado,
                concluyendo automáticamente al vencimiento del plazo pactado o al cumplirse la necesidad temporal que le dio
                origen, en términos del artículo 53 fracción II de la Ley Federal del Trabajo.<br>
                - Evaluaciones durante la Vigencia: Durante el plazo del contrato, “EL/LA TRABAJADOR/A” será
                sujeto de evaluaciones periódicas de desempeño, conforme a su Perfil de Puesto y a los anexos de “Parámetros de
                Evaluación y Medición Semanal PROSMAN”. Dichas evaluaciones tendrán únicamente fines de control interno y mejora continua, sin
                que condicionen la vigencia ni la terminación del contrato, el cual concluirá conforme a lo pactado o a lo
                dispuesto por la Ley.<br>
                - Rescisión por Causales Legales: “LA EMPRESA” podrá rescindir la relación laboral en cualquier
                momento durante la vigencia del contrato, sin responsabilidad alguna, cuando se actualicen las causales previstas
                en el artículo 47 de la Ley Federal del Trabajo, observando el procedimiento legal aplicable.<br>
                - Conclusión por Suspensión del Servicio: El contrato podrá darse por concluido de forma
                anticipada en caso de que el servicio especializado que presta “LA EMPRESA” al CLIENTE se suspenda o finalice, ya sea por
                causas fortuitas, de fuerza mayor o por decisión del CLIENTE, sin que ello genere responsabilidad adicional para “LA
                EMPRESA”.<br>
                - Reconocimiento del Trabajador: “EL/LA TRABAJADOR/A” reconoce y acepta que, en caso de
                terminación o rescisión conforme a esta cláusula, tendrá derecho exclusivamente a recibir: El salario correspondiente a
                los días efectivamente laborados y las prestaciones de ley conforme a los artículos 76, 80 y 87 de la Ley Federal del
                Trabajo, mismas que serán cubiertas dentro de los 60 (sesenta) días naturales siguientes a la firma del Aviso de
                Terminación o Rescisión Laboral.
            </p>

            <p>
                <b>SEXTA. ENTREGA DE DOCUMENTACIÓN Y CUESTIONARIO MÉDICO</b><br>
                “EL/LA TRABAJADOR/A”, en su carácter de personal operativo de limpieza, se obliga a entregar a
                “LA EMPRESA” la totalidad de la documentación requerida para su contratación, registro y alta ante las autoridades
                laborales y de seguridad pública correspondientes. Dicha documentación deberá presentarse previo al inicio de sus labores y
                comprenderá, la descrita en el “Anexo I. Perfil del Puesto y Operación del Servicio”.<br>
                “EL/LA TRABAJADOR/A” declara bajo protesta de decir verdad que la información y documentación
                entregadas son verídicas, completas y auténticas, y que no ha omitido dolosamente ningún dato, antecedente o padecimiento
                que pudiera afectar el desempeño de sus funciones o comprometer la seguridad del servicio.<br>
                Asimismo, se obliga a presentar y entregar el Cuestionario Médico de Ingreso marcado como “Anexo
                IV”, en el cual deberá manifestar con veracidad su estado de salud, antecedentes médicos, padecimientos, enfermedades o
                limitaciones físicas o psicológicas que pudieran incidir en su desempeño operativo o en el manejo del equipo de
                seguridad.
            </p>

            <p>
                En caso de que la información contenida en la documentación o en el cuestionario médico resulte
                falsa, inexacta, alterada o dolosamente omitida, ello constituirá causa de rescisión de la relación laboral sin
                responsabilidad para “LA EMPRESA”, conforme a lo establecido en el artículo 47, fracciones II y V, de la Ley Federal del Trabajo, sin
                perjuicio de las responsabilidades administrativas o penales que correspondan por falsedad en declaraciones.<br>
                De igual forma, si “EL/LA TRABAJADOR/A” não entrega la documentación completa o los documentos
                faltantes dentro del plazo que le indique “LA EMPRESA”, esta podrá retener temporalmente el pago correspondiente a los días
                laborados hasta que se cumpla con dicha obligación, considerándose dicha medida como una retención administrativa de
                control interno, no como sanción ni descuento indebido.<br>
                Asimismo, “LA EMPRESA” podrá negar el acceso o asignación al servicio hasta que se encuentre
                debidamente acreditada la identidad, capacidad, documentación y estado de salud del trabajador, en cumplimiento de las
                disposiciones establecidas en el Reglamento Interior de Trabajo y demás normatividad aplicable.
            </p>

            <p>
                <b>SÉPTIMA. EVALUACIONES PERIÓDICAS DE DESEMPEÑO DE “EL/LA TRABAJADOR/A”</b><br>
                Con el propósito de garantizar la calidad en la prestación del servicio y fomentar la mejora
                continua del personal, “LA EMPRESA” implementará evaluaciones periódicas de desempeño, aplicables a “EL/LA TRABAJADOR/A”, en los
                términos siguientes:<br>
                Durante el Contrato por obra y tiempo determinado, las evaluaciones se realizarán con una
                frecuencia semanal, bajo la supervisión directa del coordinador del proyecto y/o del encargado operativo designado por el CLIENTE,
                quienes verificarán, analizarán y documentarán la aptitud, competencia, habilidades, desempeño, puntualidad y eficiencia del
                trabajador respecto al cumplimiento de las funciones establecidas en su perfil de puesto.<br>
                Una vez concluido el Contrato por obra y tiempo determinado, dichas evaluaciones podrán
                efectuarse de manera esporádica, conforme a los criterios internos de “LA EMPRESA”, con el fin de medir la evolución del
                desempeño del trabajador y determinar su continuidad.<br>
                La evaluación de desempeño se regirá por los parámetros establecidos en el Anexo “Parámetros de
                Evaluación y Medición Semanal PROSMAN”, el cual forma parte integrante del presente contrato. Dicho anexo establece
                los estándares, objetivos y metas que deberá alcanzar “EL/LA TRABAJADOR/A”, relacionados con la limpieza, desinfección,
                orden, higiene y mantenimiento de las instalaciones asignadas para su desempeño, así como el cumplimiento de las técnicas y
                protocolos de salubridad requeridos por “EL CLIENTE”.
            </p>

            <p>
                Las evaluaciones medirán el cumplimiento de los estándares de calidad del servicio, con base en
                los siguientes rangos de desempeño:
            </p>

            <table class="table-eval">
                <thead>
                    <tr>
                        <th>PORCENTAJE OBTENIDO</th>
                        <th>EVALUACION DEL DESEMPEÑO</th>
                        <th>RESULTADO LABORAL</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>95% - 100%</td>
                        <td>Excelencia</td>
                        <td>Desempeño Optimo y Reconocible</td>
                    </tr>
                    <tr>
                        <td>94% - 85%</td>
                        <td>Buen desempeño</td>
                        <td>Cumplimiento Satisfactorio</td>
                    </tr>
                    <tr>
                        <td>84% - 71%</td>
                        <td>Condicionado</td>
                        <td>Pertenencia Sujeto a Mejora y Seguimiento Puntual</td>
                    </tr>
                    <tr>
                        <td>70% - 0%</td>
                        <td>Deficiente</td>
                        <td>No satisfactorio Causa de terminación del servicio</td>
                    </tr>
                </tbody>
            </table>

            <p>
                Los resultados de los mecanismos de supervisión y seguimiento implementados por “LA EMPRESA”
                tendrán como finalidad exclusiva documentar el cumplimiento de las obligaciones laborales asumidas por “EL/LA
                TRABAJADOR/A” durante la vigencia del Contrato por Obra y Tiempo Determinado, conforme a los procedimientos, estándares operativos
                y lineamientos internos establecidos.<br>
                Dichos resultados no condicionan la vigencia ni la terminación automática de la relación
                laboral, la cual concluirá por vencimiento del plazo pactado o por actualización de alguna de las causas de rescisión previstas en la Ley
                Federal del Trabajo.<br>
                En caso de que de los registros, reportes y evidencias documentadas se desprenda de manera
                objetiva, reiterada y comprobable el incumplimiento de las obligaciones contractuales, la ejecución deficiente de las labores
                encomendadas, la inobservancia de los procedimientos operativos o de las medidas de seguridad e higiene, o cualquier otra conducta que
                encuadre en alguna de las causales previstas en el artículo 47 de la Ley Federal del Trabajo, “LA EMPRESA” podrá rescindir
                la relación laboral sin responsabilidad patronal, observando el procedimiento legal correspondiente.<br>
                Los parámetros internos de evaluación o medición constituyen únicamente herramientas de control
                operativo y no sustituyen ni amplían las causales legales de rescisión, ni generan derechos adquiridos, expectativas de
                permanencia o garantías de permanencia más allá del plazo pactado en el contrato.
            </p>

            <p>
                Las evaluaciones se sustentan en los siguientes criterios objetivos de valoración:<br>
                a. Adaptabilidad y destreza en la ejecución de las tareas asignadas.<br>
                b. Capacidad técnica y habilidad manual en las actividades de limpieza.<br>
                c. Conducta armoniosa, respeto y colaboración en el centro de trabajo.<br>
                d. Dedicación y aplicación correcta de los procedimientos operativos, herramientas y materiales
                asignados.<br>
                e. Honestidad, disciplina y responsabilidad en el cumplimiento de sus funciones.<br>
                Los resultados serán comunicados a “EL/LA TRABAJADOR/A” y formarán parte de su expediente
                laboral, pudiendo ser considerados por “LA EMPRESA” para efectos de continuidad del contrato o, en su caso,
                terminación del mismo conforme a derecho.
            </p>

            <p>
                <b>OCTAVA. REGISTRO DE ASISTENCIA, JORNADA LABORAL Y BONO DIGITAL</b><br>
                1. Jornada Ordinaria: “LA EMPRESA” establece que la jornada laboral de “EL/LA TRABAJADOR/A” será
                de 48 (cuarenta y ocho) horas semanales, distribuidas conforme al horario asignado en el “Anexo I. Perfil del
                Puesto y Operación del Servicio”. El horario es obligatorio, debiendo el trabajador cumplir puntualmente con las horas
                establecidas.<br>
                2. Distribución y Cambio de Turno: “LA EMPRESA” queda facultada para distribuir, modificar o
                alternar la jornada laboral entre turnos diurnos, según sus necesidades operativas, sin que en ningún caso se exceda la
                jornada máxima legal prevista por la Ley Federal del Trabajo.<br>
                Asimismo, “EL/LA TRABAJADOR/A” acepta que podrá rotar turnos de manera temporal o permanente
                según requiera “LA EMPRESA”, respetando siempre los límites de la jornada legal.<br>
                3. Tiempo de Alimentación: Durante la jornada laboral, “EL/LA TRABAJADOR/A” tendrá un tiempo de
                treinta (30) minutos para ingerir alimentos, el cual se considera dentro de la jornada laboral, salvo acuerdo
                distinto que cumpla con lo permitido por la Ley Federal del Trabajo.<br>
                4. Registro de Asistencia: “EL/LA TRABAJADOR/A” deberá registrar su asistencia diariamente
                mediante el rol designado por su jefe inmediato y a través de la plataforma PROSMAN TAKS, que se instalará en su teléfono
                celular personal conforme a las instrucciones proporcionadas por “LA EMPRESA”.<br>
                El incumplimiento en el registro de asistencia será considerado como falta injustificada, sin
                perjuicio de las medidas disciplinarias que correspondan. Se concede un tiempo de tolerancia de (10) minutos antes de su
                entrada del inicio del horario laboral para realizar el registro de asistencia.<br>
                5. Bono por Uso de Aplicación Digital en Dispositivo Personal: Con motivo del uso del teléfono
                celular personal de “EL/LA TRABAJADOR/A” para la instalación y operación de la aplicación PROSMAN TASKS,
                exclusivamente para fines de registro de asistencia y control operativo, “LA EMPRESA” otorgará un bono mensual por la
                cantidad de $200.00 (doscientos pesos 00/100 M.N.). El bono será condicionado al uso efectivo de la aplicación, al
                correcto registro de asistencia y al cumplimiento de las políticas internas de uso de herramientas digitales,
                pudiendo suspenderse o retirarse en caso de incumplimiento, sin que ello genere derecho adquirido alguno.
            </p>

            <p>
                <b>NOVENA. DESCANSOS SEMANALES, DÍAS FESTIVOS Y FALTAS</b><br>
                I. Descanso Semanal: Por cada seis (6) días laborados, “EL/LA TRABAJADOR/A” tendrá derecho a un
                (1) día de descanso semanal remunerado, con el pago íntegro de su salario correspondiente.<br>
                II. Días Festivos: “EL/LA TRABAJADOR/A” también disfrutará de descanso con pago íntegro en los
                días señalados en el artículo 74 de la Ley Federal del Trabajo, siempre que corresponda a la jornada laboral
                habitual.<br>
                III. Descuento por Faltas o Incumplimiento: En caso de que “EL/LA TRABAJADOR/A” no cumpla con
                los seis días de trabajo por semana debido a faltas injustificadas, se aplicará un descuento proporcional en el
                salario correspondiente al día de descanso y al día no laborado.<br>
                IV. Retardos: Se considerarán faltas injustificadas cuando “EL/LA TRABAJADOR/A” acumule tres (3)
                retardos semanales, con descuento de un día, salvo que haya notificado previamente a su jefe inmediato y este haya
                autorizado la justificación.<br>
                Todas las disposiciones de esta cláusula se sujetan a lo previsto en los artículos 69 a 79 de la
                Ley Federal del Trabajo, garantizando el respeto a los derechos de descanso, salario y registro de asistencia de “EL/LA
                TRABAJADOR/A”.
            </p>

            <p>
                <b>DÉCIMA. REGISTRO DIGITAL DE ASISTENCIA Y USO DE HERRAMIENTAS TECNOLÓGICAS</b><br>
                “EL/LA TRABAJADOR/A” deberá contar con un correo electrónico y un teléfono inteligente
                (smartphone) con capacidad suficiente para instalar y operar la aplicación móvil proporcionada por “LA EMPRESA”, destinada al registro
                de asistencia y de las actividades realizadas durante la jornada laboral.<br>
                “EL/LA TRABAJADOR/A” tiene la obligación de registrar su asistencia mediante el sistema de la
                aplicación móvil. La omisión en dicho registro al inicio de la jornada laboral se considerará inasistencia, procediéndose al
                descuento correspondiente en su salario.<br>
                Por concepto de apoyo para el uso de datos móviles o saldo telefónico necesarios para la
                correcta operación de la aplicación institucional y la comunicación operativa, “LA EMPRESA” otorgará a favor de “EL/LA TRABAJADOR/A”
                el beneficio en los términos, montos y periodicidad establecidos en el Anexo III “Beneficios Laborales”, el cual
                forma parte integrante del presente contrato. Dicho apoyo no constituye parte integrante del salario para efectos legales, al
                tratarse de una compensación de carácter estrictamente administrativo.<br>
                Los datos generados y registrados en la aplicación móvil quedarán resguardados en el sistema
                operativo de “LA EMPRESA”, así como en el dispositivo del “EL/LA TRABAJADOR/A”, en cumplimiento de los artículos 5°, 7°, 8° y
                10° de la Ley de Protección de Datos Personales.<br>
                “EL/LA TRABAJADOR/A” recibirá las instrucciones necesarias para el uso adecuado de la
                aplicación, conforme al Manual de Contratación de “LA EMPRESA”.<br>
                Al firmar el presente contrato, “EL/LA TRABAJADOR/A” acepta la responsabilidad de descargar,
                instalar y utilizar correctamente la aplicación móvil, comprometiéndose a dar un uso responsable de la misma. El incumplimiento de
                esta obligación será considerado causa de rescisión de la relación laboral sin responsabilidad para “LA EMPRESA”, en
                términos del Artículo 47, fracción XI de la Ley Federal del Trabajo.
            </p>

            <p>
                <b>DÉCIMA PRIMERA. MEDIOS DE COMUNICACIÓN OFICIAL.</b><br>
                Para efectos de comunicación entre “LA EMPRESA” y “EL/LA TRABAJADOR/A”, se reconocen como medios
                válidos los medios digitales, incluyendo correo electrónico y aplicaciones de dispositivos móviles, los cuales se
                consideran medios de comunicación oficiales para efectos laborales y administrativos.<br>
                Por dichos medios, “EL/LA TRABAJADOR/A” podrá ser notificado de:<br><br>
                1. Comunicados relacionados con actividades laborales.<br>
                2. Envío de evaluaciones y resultados conforme a los “Parámetros de Evaluación y Medición
                Semanal Prosman”.<br>
                3. Comunicados sobre temas administrativos.<br>
                4. Comunicados de carácter legal.<br>
                5. Cualquier otra información relevante para la operatividad de “LA EMPRESA”.<br>
                6. Otros comunicados que “PROSMAN” determine necesarios para la relación laboral.<br>
                Para efectos de notificación, se establece que el correo electrónico oficial de “EL/LA
                TRABAJADOR/A” será:
                <b><span style="color:#EE0000">{{ $email }}.</span></b>.<br>
                “EL/LA TRABAJADOR/A” acepta que las notificaciones enviadas por estos medios tendrán plena
                validez, incluyendo los resultados de sus evaluaciones, avisos relacionados con incidencias laborales y, en su caso,
                notificaciones de rescisión laboral.<br>
                Asimismo, se compromete a revisar periódicamente su bandeja de entrada para dar cumplimiento a
                las notificaciones emitidas por “LA EMPRESA”.
            </p>

            <p>
                <b>DÉCIMA SEGUNDA. SALARIO Y BENEFICIOS</b><br>
                El salario que percibirá “EL/LA TRABAJADOR/A” por los servicios objeto del presente contrato
                será de $8,364.00 MXN (Ocho mil trescientos sesenta y cuatro pesos 00/100 M.N.) mensuales, el cual será pagado cada 15 y 30
                de cada mes, o el día hábil inmediato anterior en caso de que dichos días sean inhábiles.<br>
                El pago se realizará mediante transferencia electrónica a la cuenta bancaria proporcionada por
                “EL/LA TRABAJADOR/A”, dentro de la jornada laboral. El importe mencionado incluye la parte proporcional correspondiente al
                séptimo día de descanso semanal, conforme a lo dispuesto en los artículos 108 y 109 de la Ley Federal del Trabajo.<br>
                “LAS PARTES” acuerdan que “EL/LA TRABAJADOR/A” podrá acceder a los beneficios adicionales que
                proporcione “LA EMPRESA”, los cuales se encuentran descritos en el ANEXO III “Beneficios Laborales”, tales como
                premios por puntualidad y asistencia, incentivos extraordinarios u otros beneficios que “LA EMPRESA” determine.<br>
                Los beneficios señalados tendrán carácter extraordinario y de previsión social, por lo que no
                forman parte del salario base, ni se integran a éste para efectos legales o de cálculo de prestaciones.
            </p>

            <p>
                <b>DÉCIMA TERCERA. PROTECCIÓN Y TRATAMIENTO DE DATOS PERSONALES DE “EL/LA TRABAJADOR/A”</b><br>
                Conforme a lo dispuesto en los artículos 5°, 7°, 8° y 10° de la Ley Federal de Protección de
                Datos Personales en Posesión de los Particulares (LFPDPPP), “EL/LA TRABAJADOR/A” manifiesta su consentimiento libre, informado,
                expreso e inequívoco para que “LA EMPRESA” recolecte, utilice, almacene y en su caso transfiera sus datos personales,
                exclusivamente para los fines necesarios relacionados con la relación laboral y con la operación de la aplicación PROSMAN
                TRAKS, tales como:<br>
                1. Gestión de asistencia y control de actividades laborales.<br>
                2. Administración de evaluaciones de desempeño, productividad y cumplimiento de obligaciones
                laborales.<br>
                3. Control de accesos y operaciones dentro de las instalaciones y demás áreas asignadas.<br>
                4. Registro y gestión de incidencias, reportes y seguimiento de las actividades de limpieza y
                mantenimiento.<br>
                5. Cualquier otra finalidad estrictamente relacionada con la relación laboral y la correcta
                prestación de servicios a clientes.<br>
                “EL/LA TRABAJADOR/A” reconoce que tiene los siguientes derechos respecto de sus datos
                personales:<br>
                - Acceso: Conocer qué datos personales se están recabando y cómo se utilizan.<br>
                - Rectificación: Solicitar la corrección de datos inexactos o incompletos.<br>
                - Cancelación: Solicitar la eliminación de sus datos cuando la relación laboral se dé por
                concluida.<br>
                Por su parte, “EL TRABAJADOR” otorga desde este momento su consentimiento expreso e informado
                para el tratamiento de sus datos personales y, en su caso, datos sensibles o patrimoniales, conforme a lo establecido en el
                Aviso de Privacidad de “LA EMPRESA”, disponible en la página web https://prosman.com.mx. “EL/LA TRABAJADOR/A” acepta que el
                tratamiento de sus datos persona les será estrictamente confidencial, respetando las medidas de seguridad
                administrativas, técnicas y físicas implementadas por “LA EMPRESA” para protegerlos contra pérdida, acceso indebido, alteración,
                divulgación o destrucción.<br>
                Finalmente, “EL/LA TRABAJADOR/A” declara haber leído, comprendido y aceptado el presente
                tratamiento de sus datos personales y consiente que dicho tratamiento se mantenga vigente durante la relación laboral y
                por el tiempo que legalmente sea necesario para cumplir con las obligaciones de “LA EMPRESA”.<br>
                En cualquier momento, “EL/LA TRABAJADOR/A” podrá ejercer sus derechos de acceso, rectificación,
                cancelación u oposición respecto de sus datos personales, mediante los procedimientos previstos en el referido Aviso de
                Privacidad, así como solicitar la limitación o revocación de su consentimiento para el uso de sus datos, en los términos que
                establece la legislación aplicable.
            </p>

            <p>
                <b>DÉCIMA CUARTA. PRESTACIONES Y RETENCIONES LEGALES</b><br>
                “EL/LA TRABAJADOR/A” gozará de todas las prestaciones de ley que le correspondan conforme a lo
                dispuesto en la Ley Federal del Trabajo, la Ley del Seguro Social, la Ley del Instituto del Fondo Nacional de la Vivienda
                para los Trabajadores (INFONAVIT), y demás disposiciones legales aplicables, realizando las aportaciones y retenciones
                correspondientes ante los organismos correspondientes.<br>
                En caso de que “EL/LA TRABAJADOR/A” cuente con retenciones, créditos o adeudos vigentes
                derivados de relaciones laborales anteriores ante el INFONAVIT, el Fondo Nacional para el Consumo de los Trabajadores (FONACOT), o
                cualquier otra institución autorizada, deberá entregar a “LA EMPRESA” la hoja de retención o aviso correspondiente dentro
                de un plazo máximo de setenta y dos (72) horas contadas a partir de la firma del presente contrato.<br>
                Asimismo, “EL/LA TRABAJADOR/A” autoriza expresamente a “LA EMPRESA” a realizar las retenciones y
                descuentos correspondientes en una sola exhibición, en caso de que existan adeudos acumulados o varias
                aportaciones pendientes ante dichos organismos, a fin de dar cumplimiento a las obligaciones legales de ambas partes y evitar
                recargos o sanciones.
            </p>

            <p>
                <b>DÉCIMA QUINTA. CONSERVACIÓN DE UNIFORMES Y EQUIPO DE TRABAJO</b><br>
                “EL/LA TRABAJADOR/A” se obliga a portar en todo momento el uniforme y el equipo de trabajo que
                “LA EMPRESA” le proporcione para el desempeño de sus funciones, manteniéndolos en condiciones adecuadas de limpieza, orden,
                conservación y uso responsable, conforme a la naturaleza del puesto que desempeña y en cumplimiento con las
                Condiciones Generales de Trabajo contenidas en el “Anexo I. Perfil del Puesto y Operación del Servicio”, del presente contrato.<br>
                El uniforme que no sea propiedad de “EL/LA TRABAJADOR/A”, y equipo de trabajo deberán devolverse
                al término de la relación laboral, cualquiera que sea la causa de su conclusión, en condiciones de limpieza, completo,
                lavado y en buen estado de uso, atendiendo a los lineamientos establecidos. El uniforme y equipo otorgados por “LA EMPRESA”
                tienen un valor de referencia descrito en el Anexo II “Entrega de Uniforme y Responsiva de Equipo”, importe que en su caso
                será cubierto por “EL/LA TRABAJADOR/A” en los términos y condiciones ahí previstos.<br>
                En caso de pérdida, daño intencional, deterioro grave o falta de devolución del uniforme o
                equipo de trabajo, “LA EMPRESA” podrá efectuar el cobro correspondiente o retener el importe equivalente, previa justificación y
                con fundamento en el artículo 110, fracción I de la Ley Federal del Trabajo, relativo a las deducciones permitidas por concepto de
                pérdidas o daños materiales imputables al trabajador.<br>
                “EL/LA TRABAJADOR/A” reconoce que la portación y conservación del uniforme y equipo de trabajo
                forman parte de las medidas de seguridad, higiene laboral e imagen corporativa que “LA EMPRESA” implementa en cumplimiento
                de sus obligaciones patronales y de las exigencias propias del puesto desempeñado.
            </p>

            <p>
                <b>DÉCIMA SEXTA. CÓDIGO DE VESTIMENTA, HIGIENE E IMAGEN</b><br>
                “EL/LA TRABAJADOR/A”, en su carácter de auxiliar de limpieza, se obliga a mantener durante toda
                su jornada laboral una presentación personal adecuada, pulcra y ordenada, acorde con la imagen institucional de “LA
                EMPRESA” y con las normas básicas de higiene, salubridad y seguridad aplicables al desempeño de sus funciones.<br>
                Será obligación de “EL/LA TRABAJADOR/A”:<br>
                a) Portar en todo momento el uniforme de trabajo proporcionado por “LA EMPRESA”, completo y en
                condiciones adecuadas de limpieza y conservación, así como el gafete de identificación, cuando éste sea requerido por
                “LA EMPRESA”. El uniforme deberá utilizarse exclusivamente durante la jornada laboral y conforme a las
                especificaciones previstas en el Anexo II “Entrega de Uniforme y Responsiva de Equipo”, el cual forma parte integrante del
                presente contrato.<br>
                b) Mantener adecuada higiene personal, presentándose aseado/a, con ropa y calzado limpios,
                cabello limpio y recogido cuando la actividad lo requiera; uñas cortas y limpias; y observando las medidas básicas de
                salubridad necesarias para la correcta ejecución de las labores de limpieza.<br>
                c) Abstenerse de portar accesorios, joyería excesiva, prendas ajenas al uniforme o cualquier
                objeto que represente riesgo, distracción o falta de higiene durante el desempeño de sus funciones, así como elementos que
                puedan afectar su seguridad o la de terceros.<br>
                d) Conducirse con respeto, cortesía y trato adecuado hacia compañeros de trabajo, supervisores,
                personal del cliente y cualquier persona con la que tenga contacto con motivo de sus labores, evitando expresiones
                ofensivas, actitudes impropias o conductas que contravengan las normas internas de convivencia.<br>
                e) Conservar en buen estado el uniforme y el equipo de trabajo proporcionados por “LA EMPRESA”,
                siendo responsable de su uso correcto, resguardo y devolución. En caso de pérdida, daño o deterioro imputable al
                trabajador, éste se obliga a cubrir el costo correspondiente, autorizando desde este acto el descuento proporcional del
                salario, conforme a lo dispuesto por el artículo 110, fracción I, de la Ley Federal del Trabajo, previa justificación
                por escrito.<br>
                El incumplimiento de cualquiera de las obligaciones previstas en la presente cláusula será
                considerado falta laboral, y podrá dar lugar a medidas disciplinarias proporcionales, tales como amonestación o suspensión y, en
                caso de reincidencia o gravedad, a la rescisión de la relación laboral sin responsabilidad para “LA EMPRESA”, conforme
                a lo previsto en el artículo 47, fracciones II, X y XIV, de la Ley Federal del Trabajo, y en el Reglamento Interior de
                Trabajo.
            </p>

            <p>
                <b>DÉCIMA SÉPTIMA. EXÁMENES MÉDICOS Y VERACIDAD DE LA INFORMACIÓN DE SALUD</b><br>
                “EL/LA TRABAJADOR/A” acepta y conviene expresamente en someterse a los reconocimientos médicos
                que, de manera periódica o extraordinaria, según determine “LA EMPRESA”, con fundamento en lo dispuesto por la
                fracción X del artículo 134, de la Ley Federal del Trabajo.<br>
                El propósito de dichos reconocimientos será verificar la aptitud física, mental y emocional del
                trabajador para desempeñar las funciones inherentes a su puesto, así como garantizar la integridad, seguridad y confianza
                dentro del centro de trabajo o del inmueble en el que preste sus servicios.<br>
                Así mismo, “EL TRABAJADOR” se obliga a entregar, al inicio de la relación laboral y junto con la
                documentación requerida para su contratación, el examen médico correspondiente que acredite su aptitud física y de salud para
                el desempeño del puesto. Dicho examen deberá ser expedido por institución clínica o personal médico autorizado, y tendrá como
                finalidad exclusiva la evaluación de aptitud laboral, el control sanitario y la prevención de riesgos de trabajo.<br>
                “LA EMPRESA” podrá, en su caso, requerir exámenes médicos adicionales durante la vigencia de la
                relación laboral, únicamente cuando existan necesidades operativas, requerimientos del CLIENTE o disposiciones normativas
                aplicables, los cuales serán practicados por el personal médico o paramédico que designe “LA EMPRESA”, ya sea interno o
                externo.<br>
                Los resultados de los exámenes médicos serán tratados con estricta confidencialidad y utilizados
                exclusivamente para fines de control sanitario, seguridad e higiene laboral, y determinación de aptitud para el trabajo,
                conforme a la legislación aplicable.”
            </p>

            <p>
                Asimismo, “EL/LA TRABAJADOR/A” manifiesta bajo protesta de decir verdad que la información y
                datos proporcionados en el Anexo IV “Cuestionario Médico” son verídicos, completos y comprobables, reconociendo que
                cualquier falsedad, omisión o alteración en la información proporcionada constituirá una violación grave a la buena fe laboral
                y una causa de rescisión sin responsabilidad para “LA EMPRESA”, conforme a la fracción I del artículo 47 de la Ley Federal
                del Trabajo.<br>
                “EL/LA TRABAJADOR/A” autoriza expresamente a “LA EMPRESA” para el tratamiento confidencial de
                los datos médicos obtenidos con motivo de dichos exámenes, de conformidad con la Ley Federal de Protección de
                Datos Personales en Posesión de los Particulares, comprometiéndose “LA EMPRESA” a resguardar dicha información bajo estricta
                confidencialidad y a utilizarla únicamente para fines laborales.
            </p>

            <p>
                <b>DÉCIMA OCTAVA. CUMPLIMIENTO DE ESTÁNDARES DE LIMPIEZA DE OBLIGACIONES CONTRACTUALES</b><br>
                “EL/LA TRABAJADOR/A”, en su carácter de personal operativo de limpieza, se obliga a desempeñar
                sus labores con diligencia, cuidado, responsabilidad y eficiencia, cumpliendo en todo momento con las instrucciones, órdenes
                de trabajo y disposiciones operativas que reciba de “LA EMPRESA”, por conducto de sus supervisores, coordinadores o
                personal debidamente autorizado.<br>
                Asimismo, “EL/LA TRABAJADOR/A” se compromete a ejecutar correctamente las actividades de
                limpieza, aseo y mantenimiento que le sean asignadas, en estricto apego a los procedimientos operativos, rutas de limpieza,
                frecuencias, uso adecuado de materiales, herramientas y productos, así como a las normas de higiene, seguridad y calidad
                establecidas por “LA EMPRESA” y por el cliente del servicio, cuando así resulte aplicable.<br>
                El incumplimiento injustificado, la omisión reiterada, la negligencia, o la desobediencia a las
                instrucciones relacionadas directamente con las labores de limpieza, emitidas por el supervisor inmediato o personal
                autorizado de “LA EMPRESA”, constituirán causa de rescisión de la relación laboral sin responsabilidad para “LA EMPRESA”,
                conforme a lo dispuesto por el artículo 47, fracciones II, X y XIII, de la Ley Federal del Trabajo, siempre que dichas
                instrucciones sean lícitas, razonables y acordes con el puesto desempeñado.<br>
                Asimismo, “EL/LA TRABAJADOR/A” acepta que su desempeño será evaluado de manera periódica,
                conforme a los Parámetros de Evaluación y Medición Operativa de PROSMAN, así como de acuerdo con lo establecido en el
                “Anexo I. Perfil del Puesto y Operación del Servicio” y los “Parámetros de Evaluación y Medición Semanal”, los cuales forman
                parte integrante del presente contrato.<br>
                Dichas evaluaciones considerarán, entre otros aspectos, la calidad del servicio, cumplimiento de
                rutinas, orden, puntualidad, presentación, trato respetuoso, uso correcto de insumos y observancia de las políticas internas
                de eficiencia, disciplina y conducta, siendo seus resultados susceptibles de formar parte del expediente laboral y de ser considerados
                para efectos de continuidad de la relación laboral o, en su caso, adopción de medidas conforme a derecho.
            </p>

            <p>
                <b>DÉCIMO NOVENA. PROTOCOLOS SANITARIOS, DE HIGIENE</b><br>
                “LA EMPRESA”, proporcionará a “EL TRABAJADOR”, en su calidad de Auxiliar de Limpieza, el
                adiestramiento e inducción necesarios en materia de seguridad, higiene, saneamiento, control sanitario y cumplimiento
                normativo, conforme a la Ley Federal del Trabajo, así como en las Normas Oficiales Mexicanas (NOM) aplicables y demás disposiciones
                emitidas por la STPS y autoridades competentes.<br>
                “EL TRABAJADOR” se obliga a aprender, conocer, cumplir y obedecer estrictamente los
                procedimientos, protocolos, consignas operativas y medidas de seguridad e higiene establecidos por “LA EMPRESA” y, en su caso, por el
                cliente receptor del servicio, siempre que sean compatibles con la legislación laboral y con el objeto del servicio
                especializado de limpieza contratado.<br>
                Del mismo modo, “EL TRABAJADOR” se compromete a cumplir de manera obligatoria con el Protocolo
                de Seguridad Sanitaria que establezca “LA EMPRESA”, destinado a prevenir contagios, enfermedades o riesgos
                epidemiológicos en el centro de trabajo, atendiendo a las disposiciones emitidas por la Secretaría de Salud, la STPS y demás autoridades
                competentesEl incumplimiento, resistencia, omisión o negativa injustificada de “EL TRABAJADOR” a acatar los protocolos
                sanitarios, de higiene, seguridad o las instrucciones operativas relacionadas con el servicio especializado de limpieza, impartidas por
                “LA EMPRESA” o por sus representantes debidamente autorizados, constituirá causa de rescisión de la relación laboral
                sin responsabilidad para “LA EMPRESA”, en términos del artículo 47, fracción XII, de la Ley Federal del Trabajo.<br>
                Las partes reconocen que la correcta observancia de los presentes protocolos resulta esencial
                para la continuidad del contrato de servicios especializados, por lo que su incumplimiento podrá generar consecuencias laborales,
                contractuales y administrativas, sin perjuicio de las responsabilidades que legalmente correspondan.
            </p>

            <p>
                <b>VIGÉSIMA. DE LAS RESPONSABILIDADES DE “EL TRABAJADOR”</b><br>
                En cumplimiento de lo establecido en los artículos 134, 135 y 47 de la Ley Federal del Trabajo,
                así como en el Reglamento Interior de Trabajo y en el Anexo I. “Perfil del Puesto y Operación del Servicio”, “EL TRABAJADOR” se
                obliga a desempeñar sus funciones con la debida diligencia, cuidado, honestidad y apego a las normas internas de “LA
                EMPRESA”, observando en todo momento las políticas de seguridad, limpieza, disciplina, productividad y confidencialidad que
                rijan en el centro de trabajo, o en cualquier otro donde le sea asignada la prestación de sus servicios.<br>
                “EL TRABAJADOR” reconoce que, dada la naturaleza del servicio especializado de limpieza y
                mantenimiento, cualquier acción u omisión imputable a su negligencia, impericia o descuido que genere un perjuicio económico,
                material, operativo o reputacional a “LA EMPRESA” o a “EL CLIENTE”, podrá constituir una incidencia laboral, entendida como toda
                alteración, error o irregularidad en la ejecución de las funciones asignadas que derive en daño, pérdida o incumplimiento
                contractual.<br>
                En consecuencia, se establecen los siguientes lineamientos de responsabilidad:<br>
                a. “EL TRABAJADOR” deberá elaborar y entregar un reporte diario de actividades, registrando de
                manera veraz y oportuna el inicio, desarrollo y conclusión de su jornada laboral, a través de los medios
                electrónicos o físicos designados por “LA EMPRESA”. Dichos reportes serán supervisados por su jefe inmediato y servirán como base
                para la evaluación de su desempeño, conforme a lo previsto en la Cláusula Quinta del presente contrato.<br>
                b. En caso de que ocurra alguna incidencia, irregularidad, desperfecto o daño dentro del área
                asignada, “EL TRABAJADOR” estará obligado a notificarlo de manera inmediata y por escrito a su jefe inmediato
                o al área de recursos humanos, a efecto de que se determinen las acciones correctivas correspondientes. La omisión,
                falsedad o manipulación de la información contenida en dichos reportes constituirá falta grave conforme al
                artículo 47, fracciones II y X de la Ley Federal del Trabajo, dando lugar a la rescisión de la relación laboral sin
                responsabilidad para “LA EMPRESA”.<br>
                c. En el ejercicio de su puesto como Auxiliar de Limpieza, “EL TRABAJADOR” será responsable del
                manejo y uso adecuado de productos químicos, herramientas, materiales y equipos asignados para la ejecución
                de sus funciones, conforme al Anexo I. “Perfil del Puesto y Operación del Servicio”, y las normas de seguridad
                establecidas. “EL TRABAJADOR” reconoce que el uso indebido o negligente de dichos insumos, que ocasione daños a
                las instalaciones, bienes muebles o inmuebles de “EL CLIENTE”, constituye una falta imputable a su persona,
                haciéndolo responsable de los perjuicios causados.<br>
                Finalmente, “EL/LA TRABAJADOR/A” reconoce que el incumplimiento de sus obligaciones laborales,
                protocolos o lineamientos internos podrá generar incidencias disciplinarias que, según su gravedad o reiteración, podrán
                derivar en:<br>
                I. La aplicación de medidas disciplinarias internas conforme al Reglamento de Trabajo.<br>
                II. La modificación o descuento proporcional en su nómina conforme al artículo 110, fracción I,
                de la Ley Federal del Trabajo, en caso de daños o pérdidas comprobadas atribuibles a su conducta.<br>
                III. La rescisión de la relación laboral sin responsabilidad para “LA EMPRESA”, en los términos
                del artículo 47 del mismo ordenamiento legal.
            </p>

            <p>
                <b>VIGÉSIMA PRIMERA. RESPONSABILIDAD CIVIL, REPARACIÓN DE DAÑOS</b><br>
                De conformidad con lo dispuesto por el artículo 32 de la Ley Federal del Trabajo, en relación
                con los artículos 1910, 1913, 1915, 2104, 2106 y 2110 del Código Civil Federal, así como sus correlativos del Código Civil del
                Estado de Puebla, “EL TRABAJADOR”, en su carácter de auxiliar de limpieza, será responsable civilmente frente a “LA EMPRESA” por
                los daños y perjuicios que cause de manera dolosa, culposa o por negligencia, durante el desempeño de sus labores o con motivo de
                la relación laboral.<br>
                Dicha responsabilidad comprenderá los daños ocasionados a instalaciones, mobiliario, equipo,
                herramientas, materiales de limpieza o cualquier otro bien propiedad de “LA EMPRESA” o del CLIENTE, siempre que exista
                determinación objetiva y comprobable de que el daño es directamente imputable a la conducta de “EL TRABAJADOR”.<br>
                Se considerarán causas de responsabilidad civil, de manera enunciativa mas no limitativa:<br>
                a. El uso indebido, incorrecto o negligente de productos químicos, herramientas o equipos de
                limpieza.<br>
                b. El daño, pérdida o deterioro grave de bienes asignados a su uso o resguardo.<br>
                c. La ejecución de actos dolosos o conductas intencionales que generen un perjuicio económico.<br>
                d. El incumplimiento de instrucciones básicas de trabajo que tenga como consecuencia un daño
                material comprobable.<br>
                Cuando se acredite la existencia de responsabilidad civil, “EL TRABAJADOR” se obliga a reparar
                íntegramente el daño causado, ya sea mediante restitución, reposición del bien o indemnización económica, según lo determine
                “LA EMPRESA” conforme a derecho.<br>
                “EL TRABAJADOR” acepta firmar un pagaré por los daños ocasionados por dolo, negligencia o mal
                uso del equipo o materiales, y serán descontados proporcionalmente de su salario previa determinación y comprobación de la
                responsabilidad correspondiente, conforme al artículo 110, fracción I, de la Ley Federal del Trabajo. Asimismo,
                si el daño reviste gravedad o implica afectaciones patrimoniales significativas, “LA EMPRESA” podrá ejercer las acciones
                legales civiles o penales conducentes en términos de los artículos 1910, 1913 y 2110 del Código Civil Federal, sin perjuicio de las
                sanciones laborales que resulten aplicables.<br>
                En tal sentido, “EL TRABAJADOR” reconoce y acepta que su incumplimiento a las obligaciones
                contractuales o legales que le corresponden puede dar lugar a:<br>
                I. La reintegración monetaria por los daños ocasionados.<br>
                II. La modificación o descuento en su nómina cuando se determine una incidencia atribuible a su
                conducta.<br>
                III. La rescisión de la relación laboral sin responsabilidad para “LA EMPRESA”, conforme a las
                causas previstas en el artículo 47 de la Ley Federal del Trabajo.<br>
                Por lo tanto, “EL TRABAJADOR” se constituye en responsable directo ante “LA EMPRESA” y “EL
                CLIENTE” por los daños que se generen como consecuencia de su actuar negligente o contrario a las normas laborales,
                administrativas o de seguridad, reconociendo expresamente que dichos actos podrán ser materia de responsabilidad laboral, civil
                o penal, según corresponda a la naturaleza del daño y la competencia de las autoridades respectivas.
            </p>

            <p>
                <b>VIGÉSIMA SEGUNDA. EXÁMENES DE DETECCIÓN DE ALCOHOL Y SUSTANCIAS</b><br>
                “EL/LA TRABAJADOR/A” reconoce y acepta que, en atención a la naturaleza de las labores de
                limpieza que desempeña, las cuales implican el uso de herramientas, equipos, insumos químicos y la prestación del servicio
                within instalaciones del CLIENTE, “LA EMPRESA” podrá aplicar exámenes médicos y pruebas de detección de alcohol, drogas,
                sustancias psicotrópicas, estupefacientes u otras que afecten sus facultades físicas o mentales, con la finalidad de
                garantizar la seguridad, salud, orden y adecuado desempeño del servicio.<br>
                Dichas pruebas podrán practicarse de manera periódica, aleatoria o extraordinaria, cuando “LA
                EMPRESA” lo considere necesario, particularmente en los siguientes supuestos:<br>
                - Cuando existan indicios razonables de consumo de alcohol o sustancias prohibidas durante la
                jornada laboral.<br>
                - En caso de accidentes, incidentes, omisiones, negligencias o conductas irregulares
                relacionadas con la prestación del servicio.<br>
                - Cuando sea necesario verificar que el trabajador se encuentra en condiciones físicas y
                mentales adecuadas para desempeñar sus labores de manera segura y eficiente.<br>
                “EL/LA TRABAJADOR/A” se obliga a someterse a dichas evaluaciones en los términos, lugares y
                condiciones que determine “LA EMPRESA”, otorgando su consentimiento expreso para su aplicación y para el tratamiento
                confidencial de los resultados, conforme a lo dispuesto por la Ley Federal del Trabajo, la Ley Federal de Protección de Datos
                Personales en Posesión de los Particulares y demás normatividad aplicable en materia de seguridad y salud en el trabajo.<br>
                En caso de que los resultados arrojen consumo positivo de alcohol, drogas o sustancias
                prohibidas, o bien, si “EL/LA TRABAJADOR/A” se niega injustificadamente a someterse a las pruebas, dicha conducta se
                considerará falta grave, al comprometer la seguridad propia, de terceros, de las instalaciones y del servicio, y constituirá
                causa de rescisión de la relación laboral sin responsabilidad para “LA EMPRESA”, conforme a lo dispuesto por el artículo 47,
                fracciones II y X, de la Ley Federal del Trabajo.<br>
                Las partes reconocen que la aplicación de los exámenes aquí previstos no constituye acto
                discriminatorio, sino una medida preventiva, proporcional y necesaria, orientada a preservar condiciones adecuadas de seguridad,
                salud y disciplina laboral, en términos de los artículos 132, fracción XVI, y 134, fracción II, de la Ley Federal del Trabajo.
            </p>

            <p>
                <b>VIGÉSIMA TERCERA. PROHIBICIÓN DE USO DE TELÉFONO CELULAR Y DISPOSITIVOS ELECTRÓNICOS</b><br>
                “EL/LA TRABAJADOR/A”, en su carácter de auxiliar de limpieza, reconoce que el uso de teléfonos
                celulares, audífonos o cualquier dispositivo electrónico personal durante la jornada laboral distrae la atención, afecta la
                correcta ejecución de las labores asignadas y puede generar riesgos de accidentes, especialmente por el manejo de herramientas, equipos,
                superficies húmedas y productos de limpieza, así como incumplimientos en los estándares de calidad del servicio prestado al
                CLIENTE.<br>
                Por lo anterior, queda prohibido el uso de teléfonos celulares, audífonos, relojes inteligentes,
                reproductores de música, tabletas u otros dispositivos electrónicos personales durante la jornada laboral, mientras “EL/LA
                TRABAJADOR/A” se encuentre realizando actividades operativas, en el área asignada o en desplazamiento dentro de las instalaciones
                donde se presta el servicio, salvo en los siguientes casos excepcionales:<br>
                a. Emergencia personal o familiar, debidamente justificada y comunicada a su jefe inmediato o al
                área de Recursos Humanos.<br>
                b. Autorización expresa de “LA EMPRESA”, cuando el uso del dispositivo sea estrictamente
                necesario para fines operativos, de comunicación interna o de reporte del servicio.<br>
                Fuera de los supuestos anteriores, el uso del teléfono celular únicamente podrá realizarse
                durante los tiempos de descanso o alimentos, en las áreas previamente designadas por “LA EMPRESA” o por el CLIENTE, nunca durante
                la ejecución activa de las labores de limpieza.<br>
                Durante la jornada laboral, “EL/LA TRABAJADOR/A” deberá mantener su teléfono celular apagado o
                en modo silencioso, salvo autorización expresa para uso controlado por motivos operativos.<br>
                El incumplimiento de esta disposición será considerado falta laboral, de conformidad con el
                Reglamento Interior de Trabajo, el artículo 135, fracciones II, III y IX, de la Ley Federal del Trabajo, y las políticas internas
                de “LA EMPRESA”, pudiendo dar lugar a amonestación, suspensión o rescisión de la relación laboral sin responsabilidad para “LA
                EMPRESA”, en caso de reincidencia o cuando el uso indebido provoque distracción, omisión en el servicio, accidentes, daños
                materiales o incumplimiento de las obligaciones contractuales frente al CLIENTE.<br>
                “LA EMPRESA” podrá implementar mecanismos de supervisión razonables para verificar el
                cumplimiento de esta cláusula, respetando en todo momento la privacidad del trabajador y los principios establecidos en la Ley
                Federal de Protección de Datos Personales en Posesión de los Particulares.
            </p>

            <p>
                <b>VIGÉSIMA CUARTA. DE LA CONFIDENCIALIDAD Y PROTECCIÓN DE INFORMACIÓN</b><br>
                “EL TRABAJADOR” se obliga, en los términos de los artículos 47 fracción IX y 134 fracción XIII
                de la Ley Federal del Trabajo, así como de los artículos 82, 85, 86 y demás relativos de la Ley de la Propiedad Industrial, a
                guardar absoluta confidencialidad y reserva profesional respecto de toda información técnica, operativa, comercial, administrativa o
                de cualquier naturaleza que conozca o a la cual tenga acceso con motivo del desempeño de sus funciones en “LA EMPRESA” o
                durante la prestación de los servicios al CLIENTE.<br>
                Esta obligación comprende, de manera enunciativa más no limitativa, los secretos industriales,
                fórmulas, procesos, procedimientos, estrategias de negocio, bases de datos, información financiera, listas de
                clientes, manuales operativos, políticas internas, documentación técnica, informes de desempeño, reportes de supervisión, contraseñas, y
                en general, cualquier información reservada o confidencial, ya sea que se encuentre contenida en documentos físicos,
                medios electrónicos, magnéticos o digitales.<br>
                “EL TRABAJADOR” reconoce que dicha información constituye propiedad exclusiva de “LA EMPRESA”
                y/o de “EL CLIENTE”, y que su uso indebido, divulgación, reproducción o transmisión sin autorización escrita constituye
                causa justificada de rescisión laboral sin responsabilidad para “LA EMPRESA”, conforme a lo dispuesto por los artículos antes
                citados, así como una infracción susceptible de responsabilidad civil, administrativa o penal, en términos de lo previsto en la
                Ley Federal de Protección a la Propiedad Industrial y en el Título Vigésimo Sexto del Código Penal Federal (“De los Delitos en
                Materia de Derechos de Autor y Propiedad Industrial”).<br>
                Asimismo, “EL TRABAJADOR” se obliga a no utilizar la información confidencial obtenida para
                beneficio propio o de terceros, ni durante la vigencia de la relación laboral ni con posterioridad a su terminación, conservando
                esta obligación de confidencialidad por tiempo indefinido, conforme al principio de buena fe laboral y a la protección de los
                intereses legítimos de “LA EMPRESA”.<br>
                “EL TRABAJADOR” reconoce que el incumplimiento a las obligaciones de confidencialidad o el uso
                indebido de la información a la que tenga acceso, autoriza a “LA EMPRESA” para rescindir la relación laboral sin
                responsabilidad alguna y ejercer las acciones legales correspondientes, incluyendo la reclamación de daños y perjuicios que resulten
                procedentes conforme a derecho.
            </p>

            <p>
                <b>VIGÉSIMA QUINTA. DE LAS MODIFICACIONES, ADICIONES, PRÓRROGAS Y TERMINACIÓN DEL CONTRATO.</b><br>
                Cualquier modificación, adición, prórroga o complemento al presente contrato deberá formalizarse
                by escrito mediante la celebración de un convenio modificatorio o adendum debidamente firmado por “LA EMPRESA” y “EL
                TRABAJADOR”, los cuales formarán parte integrante del contrato individual de trabajo desde el momento de su suscripción.<br>
                Las partes convienen expresamente que ninguna modificación verbal, acuerdo informal o
                comunicación electrónica que no cumpla con los requisitos antes señalados tendrá validez o surtirá efecto jurídico alguno, salvo
                disposición expresa y escrita de “LA EMPRESA”.<br>
                Las modificaciones que impliquen cambios en las condiciones de trabajo —como jornada, salario,
                funciones o lugar de prestación del servicio— deberán ajustarse estrictamente a lo previsto por los artículos 57, 58, 59, 60,
                61, 69, 73, 78, 82, 83, 85 y demás relativos de la Ley Federal del Trabajo, garantizando en todo momento la protección de los
                derechos mínimos del trabajador y el cumplimiento de las disposiciones aplicables.<br>
                De igual manera, el presente contrato podrá ser rescindido, terminado o dado por concluido
                únicamente por las causas y bajo los procedimientos establecidos en los artículos 42, 43, 46, 47, 53 y demás relativos de la Ley
                Federal del Trabajo, distinguiendo entre rescisión con y sin responsabilidad para las partes, o por mutuo consentimiento expreso.<br>
                En caso de terminación anticipada o rescisión, “LA EMPRESA” conservará la facultad de documentar
                mediante acta administrativa, dictamen de área jurídica o informe de recursos humanos las causas objetivas que
                la motiven, garantizando el debido proceso laboral, la notificación correspondiente y el cumplimiento de las formalidades
                legales.<br>
                Asimismo, las prórrogas contractuales que acuerden las partes deberán constar por escrito antes
                del vencimiento del término originalmente pactado, y surtirán efectos a partir de la fecha que se indique en el instrumento
                correspondiente.<br>
                Finalmente, ambas partes reconocen que cualquier disposición no prevista en este contrato o en
                sus anexos se regirá por lo establecido en la Ley Federal del Trabajo, el Reglamento Interior de Trabajo de la Empresa y
                demás disposiciones legales y reglamentarias aplicables.
            </p>

            <p>
                <b>VIGÉSIMA SEXTA. DE LOS ADEUDOS Y RETENCIONES AL TÉRMINO DE LA RELACIÓN LABORAL</b><br>
                En caso de que al momento de la terminación, rescisión o conclusión de la relación laboral, “EL
                TRABAJADOR” mantenga algún adeudo, saldo pendiente o responsabilidad económica con “LA EMPRESA”, derivado de anticipos,
                préstamos, faltantes de caja, daños a bienes, herramientas, uniformes, dispositivos electrónicos, equipos de trabajo,
                incumplimientos contractuales, sanciones administrativas, pérdidas imputables o cualquier otra obligación económica legítimamente
                comprobada, autoriza expresamente desde este momento a “LA EMPRESA” para efectuar la retención correspondiente del importe
                adeudado sobre las cantidades que deban pagársele por concepto de finiquito, liquidación o cualquier otra prestación
                económica, conforme a lo dispuesto en los artículos 110, fracción I y III, y 113 de la Ley Federal del Trabajo.<br>
                En el supuesto de que el monto del adeudo exceda las cantidades que correspondan al trabajador
                por concepto de finiquito o liquidación, “EL TRABAJADOR” se obliga a cubrir el saldo insoluto dentro de un plazo no mayor a
                cinco (5) días hábiles contados a partir de la fecha de terminación de la relación laboral, pudiendo “LA EMPRESA” ejercer las
                acciones legales civiles, mercantiles o penales que resulten procedentes para el cobro total del adeudo y la reparación de los daños y
                perjuicios ocasionados.<br>
                “LA EMPRESA” queda facultada para documentar y respaldar dichos adeudos mediante recibos,
                comprobantes internos, reportes de incidencias, actas administrativas, registros electrónicos o cualquier otro medio de prueba
                fehaciente que acredite la existencia y cuantía del adeudo, lo que constituirá prueba plena en cualquier procedimiento judicial o
                administrativo.<br>
                Asimismo, “EL TRABAJADOR” reconoce y acepta que los descuentos o retenciones efectuados en
                términos de la presente cláusula son legítimos, voluntarios y autorizados por escrito, renunciando expresamente a
                ejercer acción o reclamación en contra de “LA EMPRESA” por dichos conceptos, al ser éstos consecuencia directa de obligaciones
                previamente asumidas en el marco de la relación laboral.<br>
                Finalmente, ambas partes acuerdan que las disposiciones de la presente cláusula subsistirán y
                conservarán su eficacia jurídica aún después de la terminación de la relación laboral, hasta el total cumplimiento de las
                obligaciones económicas a cargo de “EL TRABAJADOR”.
            </p>

            <p>
                <b>VIGÉSIMA SÉPTIMA. TERMINACIÓN LABORAL POR TERMINACIÓN ANTICIPADA CON “EL CLIENTE”.</b><br>
                “LAS PARTES” convienen expresamente que, en el supuesto de que el Contrato de Prestación de
                Servicios celebrado entre “LA EMPRESA” y “EL CLIENTE” sea rescindido, terminado o suspendido anticipadamente, ya sea por
                causas imputables o no imputables a “LA EMPRESA”, de carácter fortuito, técnico, económico, operativo o administrativo,
                y siempre que dicha terminación implique el cese o suspensión definitiva del servicio especializado de limpieza que actualmente
                presta “EL TRABAJADOR”, la relación laboral entre “LA EMPRESA” y “EL TRABAJADOR” podrá darse por terminada sin
                responsabilidad para “LA EMPRESA”, de conformidad con los artículos 53, fracción I, 434, fracción I y 437 de la Ley Federal del
                Trabajo.<br>
                En tales circunstancias, “LA EMPRESA” cubrirá a “EL TRABAJADOR” el salario devengado hasta el
                último día efectivamente laborado, así como las prestaciones legales proporcionales que le correspondan conforme a
                derecho (vacaciones, prima vacacional, aguinaldo y demás conceptos derivados de la relación laboral), incluyendo, en su
                caso, una gratificación compensatoria determinada discrecionalmente por “LA EMPRESA”, en atención a la duración del
                servicio, desempeño y cumplimiento de las obligaciones contractuales, la cual no tendrá carácter salarial ni integrará
                la base de cálculo para efectos de seguridad social o liquidación.<br>
                Asimismo, “LA EMPRESA” podrá ofrecer a “EL TRABAJADOR” la posibilidad de reubicación en otro
                centro de trabajo o con otro cliente dentro de la misma ciudad o localidad, siempre que existan plazas vacantes compatibles
                con su perfil, experiencia y nivel de desempeño, conforme al Anexo I. “Perfil del Puesto y Operación del Servicio”, y las políticas
                internas de reclutamiento. En caso de aceptar la reubicación, “EL TRABAJADOR” deberá firmar el convenio modificatorio o adenda
                correspondiente, que formalizará la continuidad de la relación laboral bajo las nuevas condiciones.<br>
                “EL TRABAJADOR” manifiesta conocer y aceptar que la terminación de su relación laboral derivada
                de la terminación anticipada del contrato de servicios con “EL CLIENTE” no constituye despido injustificado, sino un supuesto
                legal de extinción de la relación laboral sin responsabilidad para “LA EMPRESA”, en términos de los artículos citados y demás
                aplicables de la Ley Federal del Trabajo.
            </p>

            <p>
                <b>VIGÉSIMA OCTAVA. FIRMA ELECTRÓNICA Y CONSENTIMIENTO DIGITAL</b><br>
                Las partes convienen expresamente que, en sustitución de la firma autógrafa original, el
                presente contrato individual de trabajo, así como cualquier otro documento, anexo, consentimiento, aviso, aprobación o comunicación
                relacionada con el mismo, podrá ser firmado, aceptado o validado mediante el uso de firmas electrónicas, digitales, numéricas,
                alfanuméricas, biométricas, huellas de voz o cualquier otro medio tecnológico de autenticación que permita identificar de manera
                indubitable a las partes.<br>
                Dichas firmas y registros electrónicos tendrán plena validez y eficacia jurídica, produciendo
                los mismos efectos legales que la firma autógrafa, conforme a lo dispuesto por los artículos 89, 1803 y 1834 Bis del Código Civil
                Federal, 52 del Código de Comercio, así como en observancia de la Norma Oficial Mexicana NOM-151-SCFI-2016 y demás disposiciones
                aplicables en materia de documentos electrónicos, mensajes de datos y conservación de información digital.<br>
                “LA EMPRESA” conservará los formatos digitales del contrato y de los documentos relacionados,
                garantizando su integridad, autenticidad, disponibilidad y accesibilidad en términos de ley, y los pondrá a disposición de
                “EL TRABAJADOR” en todo momento, previa solicitud escrita o electrónica.<br>
                Se entenderá que toda comunicación, documento o notificación enviada por “LA EMPRESA” al correo
                electrónico o número telefónico proporcionado por “EL TRABAJADOR” al momento de la contratación, se tendrá por
                legalmente entregada en el momento de su envío, siempre que exista constancia o confirmación de recepción del mensaje o
                archivo correspondiente.<br>
                Asimismo, “EL TRABAJADOR” contará con un plazo de setenta y dos (72) horas naturales contadas a
                partir de la confirmación de recepción del presente contrato para firmarlo y devolverlo por los medios digitales
                designados por “LA EMPRESA”. En caso de omitir dicha formalización en el plazo señalado, “LA EMPRESA” podrá retener temporalmente el
                pago de los salarios devengados hasta la entrega del documento firmado y en caso de no manifestar su consentimiento
                expreso para continuar con la relación laboral, se entenderá que no desea mantener vigente dicha relación, por lo que “LA
                EMPRESA” procederá a la rescisión de la relación laboral sin responsabilidad patronal, conforme a lo previsto en el artículo 47,
                fracción XI, de la Ley Federal del Trabajo.
            </p>

            <p>
                <b>VIGÉSIMA NOVENA. ACUERDOS CONCILIATORIOS DE CARÁCTER PRIVADO.</b><br>
                En el supuesto de que ambas partes acuerden dar por terminada la relación laboral mediante
                acuerdos conciliatorios de carácter privado, dichos acuerdos podrán celebrarse a través de medios digitales y electrónicos
                incluyendo, pero no limitándose a plataformas como Zoom, WhatsApp, Teams u otros dispositivos electrónicos accesibles para ambas
                partes. Los convenios resultantes de estas negociaciones tendrán plena validez jurídica, siempre que se cumpla con los
                requisitos establecidos por la Ley Federal del Trabajo para la formalización de convenios de terminación de la relación
                laboral.
            </p>

            <p>
                <b>TRIGÉSIMA. LEY APLICABLE, JURISDICCIÓN Y COMPETENCIA</b><br>
                Las partes convienen expresamente que todas las relaciones laborales, derechos, obligaciones y
                efectos derivados del presente contrato se regirán en todo momento por lo dispuesto en la Ley Federal del Trabajo, así como por
                la normativa aplicable en materia laboral, de seguridad social y protección de datos personales.<br>
                Para la interpretación, ejecución, cumplimiento o resolución de cualquier controversia,
                conflicto o discrepancia que surja con motivo de este contrato, las partes se someten expresamente a la jurisdicción y competencia de
                los Centros de Conciliación y de los Tribunales Laborales del Estado de Puebla, conforme a lo establecido en los artículos
                correspondientes de la Ley Federal del Trabajo.<br>
                Se establece que la competencia territorial será determinada de acuerdo con el domicilio del
                centro de trabajo donde el trabajador preste sus servicios, sin perjuicio de que las partes puedan acudir a mecanismos de conciliación
                y mediación previos, en términos de la Ley Federal del Trabajo, garantizando la protección de los derechos de ambas partes y la
                seguridad jurídica en la relación laboral.
            </p>

            <p>
                Leído que fue el presente contrato por las partes, e impuestas de su contenido y fuerza legal,
                lo firman al alcance, en Puebla, pue a, <span style="color:#EE0000" id="edad"> {{ $fechaIngreso }}</span>
            </p>

        </div>

        <!-- Sección de Firmas (Adaptada a tabla para que salgan lado a lado en DomPDF) -->
        <table class="signatures-table">
            <tr>
                <td class="signature-box">
                    <img src="{{ public_path('img/anexos/firmaOF.png') }}"
                        alt="Firma representante"
                        style="max-height: 90px; max-width: 100%; object-fit: contain;">
                    <hr style="width: 60%; margin: 10px auto;">
                    <span class="fw-bold" style="display: block;">JANETT FLORES ESPINOSA</span>
                    <span class="text-muted">Representante Legal</span>
                </td>
                <td class="signature-box">
                    <img src="{{ public_path('storage/Datos_Colaborador/' . $idColaborador . '/historial/firmas_colaborador/firma_' . $idColaborador . '.png') }}"
                        alt="Firma trabajador"
                        style="max-height: 90px; max-width: 70%; object-fit: contain;">
                    <hr style="width: 60%; margin: 10px auto;">
                    <h5 class="fw-bold text-uppercase text-dark" style="margin: 5px 0;">
                        {{ $nombreCompleto }}
                    </h5>
                    <span class="text-muted">TRABAJADOR</span>
                </td>
            </tr>
        </table>

        <!-- Adendum -->
        <div class="adendum-box">
            <h5 class="fw-bold text-uppercase text-center" style="font-size: 1.1rem; margin-bottom: 12px;">ADEMDUM</h5>
            <p>
                ACUERDO DE VOLUNTADES SOBRE LA VIGENCIA Y TERMINACIÓN DE LA RELACIÓN LABORAL. “LAS PARTES”
                manifiestan su voluntad de que, llegada la
                fecha señalada, la relación laboral pueda darse por terminada de mutuo consentimiento, de
                conformidad con lo dispuesto en el artículo 53, fracción I, de la Ley Federal
                del Trabajo, mediante la formalización del convenio correspondiente y el pago de las
                prestaciones laborales devengadas. La posibilidad de renovar o continuar la
                relación laboral estará sujeta a la disponibilidad de servicios contratados por “LA EMPRESA”,
                las necesidades operativas y la evaluación objetiva del desempeño,
                cumplimiento de funciones, asistencia y observancia de las obligaciones laborales de “EL/LA
                TRABAJADOR/A”, sin que dicha evaluación implique renuncia a los
                derechos reconocidos por la legislación laboral. En caso de que “LAS PARTES” acuerden continuar
                la relación laboral, deberán formalizar por escrito las condiciones
                correspondientes, respetando la antigüedad y los derechos laborales adquiridos.
            </p>
        </div>

    </div>

</body>
</html>