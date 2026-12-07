import type { LegalDocuments } from '@/legal';

/**
 * Spanish translation of en.ts (terms of use, privacy policy and cookie policy).
 * It must keep the same documents, section ids, block shapes and placeholders as en.ts
 * (legal.spec.ts checks it). Placeholders such as {operator} are filled from GET /api/legal.
 */
const es: LegalDocuments = {
    terms: {
        title: 'Términos de uso',
        summary:
            'Estos términos regulan el uso de {app}, un servicio que recopila registros públicos de ensayos clínicos, permite buscarlos y envía alertas y resúmenes sobre sus cambios. Léalos junto con la política de privacidad.',
        sections: [
            {
                id: 'operator',
                heading: 'Quién presta el servicio',
                body: [
                    '{app} es prestado por {operator}, {address}, {country} (registro: {registration}). Puede contactarnos en {contactEmail}.',
                    'Al crear una cuenta, usted acepta estos términos (versión {version}). Si no los acepta, no utilice el servicio.',
                ],
            },
            {
                id: 'not-advice',
                heading: 'Los datos de los registros no constituyen consejo médico',
                body: [
                    'El servicio muestra la información que registros como ClinicalTrials.gov publican sobre estudios clínicos. No recomienda ningún tratamiento ni estudio, ni decide si una persona es elegible para participar.',
                    'Los registros pueden estar incompletos, desactualizados o ser erróneos, y pueden cambiar después de que los importemos. Compruebe siempre el registro en el registro de origen y consulte a un profesional de la salud cualificado y al equipo del estudio antes de tomar cualquier decisión sobre su salud.',
                    'Los resúmenes con IA son generados por un modelo de lenguaje a partir de hechos públicos de los registros. Pueden contener errores u omisiones; cada resumen enlaza a los registros en los que se basa para que pueda comprobarlo.',
                ],
            },
            {
                id: 'eligibility',
                heading: 'Quién puede usar el servicio',
                body: [
                    'Debe tener al menos {minimumAge} años y capacidad para celebrar un contrato vinculante conforme a la ley que le sea aplicable. El servicio está destinado a un uso profesional e informativo.',
                    'Si utiliza el servicio en nombre de una organización, confirma que puede aceptar estos términos en su nombre.',
                ],
            },
            {
                id: 'account',
                heading: 'Su cuenta',
                body: [
                    'Proporcione información exacta, mantenga su contraseña en secreto e infórmenos en {contactEmail} si cree que otra persona ha usado su cuenta. Usted es responsable de la actividad realizada con su cuenta, salvo que se deba a que no la protegimos adecuadamente.',
                    'Los propietarios de equipos deciden a quién invitan a su equipo. Los miembros pueden ver las búsquedas guardadas y los resúmenes compartidos del equipo.',
                ],
            },
            {
                id: 'acceptable-use',
                heading: 'Uso aceptable',
                body: [
                    'Usted se compromete a no:',
                    {
                        list: [
                            'usar el servicio infringiendo cualquier ley o los términos o licencias de los registros cuyos datos muestra;',
                            'copiar o extraer masivamente datos de los registros a través del servicio, ni superar los límites de solicitudes de la API;',
                            'intentar acceder a cuentas, equipos o datos que no le pertenecen, ni eludir las medidas de seguridad o los límites de uso;',
                            'interferir en el servicio, por ejemplo enviando código malicioso o sobrecargándolo;',
                            'presentar el contenido del servicio como consejo médico o como una decisión sobre la elegibilidad de una persona para un estudio.',
                        ],
                    },
                    'Podemos suspender o cerrar una cuenta que incumpla estas normas, previo aviso cuando la ley lo exija.',
                ],
            },
            {
                id: 'registry-data',
                heading: 'Datos de los registros y licencias',
                body: [
                    'Cada registro publica sus datos según sus propios términos. La página de fuentes de datos indica los registros, sus licencias y la atribución que exigen.',
                    'No reivindicamos la propiedad de los datos de los registros. El uso que haga de ellos fuera del servicio se rige por los términos del registro correspondiente.',
                ],
            },
            {
                id: 'plans',
                heading: 'Planes, pago y cancelación',
                body: [
                    'La búsqueda, los detalles de los estudios, el historial de cambios y las alertas básicas son gratuitos. Los planes de pago añaden funciones como los resúmenes con IA y los espacios de trabajo de equipo; sus precios se muestran en la página de precios en dólares estadounidenses por mes, más los impuestos aplicables.',
                    'Los pagos son procesados por Stripe. Los planes de pago se renuevan cada mes hasta que se cancelan. Puede cancelar en cualquier momento desde su cuenta; el plan sigue activo hasta el final del período ya pagado y no se renueva después.',
                    'Podemos modificar los precios para períodos futuros. Se lo comunicaremos con antelación y podrá cancelar antes de que se aplique el nuevo precio.',
                    'Cuando la ley de su país otorgue a los consumidores un derecho de desistimiento o de reembolso, usted conserva ese derecho. En los demás casos, los pagos de un período ya iniciado no se reembolsan.',
                ],
            },
            {
                id: 'availability',
                heading: 'Disponibilidad y cambios en el servicio',
                body: [
                    'Trabajamos para mantener el servicio disponible y los datos importados actualizados, pero no podemos garantizar que funcione sin interrupciones ni errores, ni que esté completo. Los registros pueden modificar o dejar de publicar datos sin previo aviso.',
                    'Podemos añadir, modificar o eliminar funciones. Si un cambio reduce de forma sustancial una función de pago que esté utilizando, se lo comunicaremos y podrá cancelar.',
                ],
            },
            {
                id: 'liability',
                heading: 'Responsabilidad',
                body: [
                    'En la medida en que la ley lo permita, el servicio se presta "tal cual" y no somos responsables de las decisiones tomadas con base en los datos de los registros o en los resúmenes con IA, ni de los daños indirectos o consecuentes.',
                    'Nada de lo dispuesto en estos términos limita la responsabilidad que no puede limitarse por ley, como la responsabilidad por muerte o lesiones personales causadas por negligencia, por fraude o conforme a la legislación imperativa de protección de los consumidores.',
                ],
            },
            {
                id: 'ownership',
                heading: 'Propiedad intelectual',
                body: [
                    'El software, el diseño y los textos del servicio pertenecen a {operator} o a sus licenciantes. Usted conserva los derechos sobre el contenido que crea, como los nombres y criterios de sus búsquedas guardadas, y nos autoriza a utilizarlo únicamente para prestar el servicio.',
                ],
            },
            {
                id: 'termination',
                heading: 'Terminación del contrato',
                body: [
                    'Puede dejar de usar el servicio en cualquier momento y solicitarnos que eliminemos su cuenta escribiendo a {privacyEmail}. Podemos poner fin al contrato con un preaviso razonable, o de forma inmediata en caso de incumplimiento grave de estos términos.',
                ],
            },
            {
                id: 'changes',
                heading: 'Cambios en estos términos',
                body: [
                    'Podemos actualizar estos términos. Le informaremos de los cambios sustanciales por correo electrónico o en la aplicación antes de que entren en vigor. Si no los acepta, puede cerrar su cuenta antes de esa fecha.',
                ],
            },
            {
                id: 'law',
                heading: 'Ley aplicable y sus derechos locales',
                body: [
                    'Estos términos se rigen por la ley de {governingLaw}. Si usted es consumidor, conserva además la protección de las leyes imperativas del país en el que reside y puede presentar una reclamación ante sus tribunales. En particular:',
                    {
                        list: [
                            'América Latina hispanohablante: se aplica la ley de protección del consumidor de su país y puede acudir a su autoridad de consumo, por ejemplo: en México, la Ley Federal de Protección al Consumidor y la Procuraduría Federal del Consumidor (PROFECO); en Argentina, la Ley 24.240 de Defensa del Consumidor y la Ventanilla Única Federal de Defensa del Consumidor; en Colombia, el Estatuto del Consumidor (Ley 1480 de 2011) y la Superintendencia de Industria y Comercio; en Chile, la Ley 19.496 y el SERNAC; y en Perú, el Código de Protección y Defensa del Consumidor (Ley 29571) y el INDECOPI.',
                            'Unión Europea y Espacio Económico Europeo: no se ven afectados los derechos que le reconoce el Derecho de consumo de la UE, incluidas la Directiva sobre los derechos de los consumidores y la Directiva sobre contenidos y servicios digitales. En España se aplica el texto refundido de la Ley General para la Defensa de los Consumidores y Usuarios (Real Decreto Legislativo 1/2007), que le reconoce el derecho de desistimiento en los casos y plazos que establece, y puede acudir a las Juntas Arbitrales de Consumo. También puede recurrir a los organismos de resolución de litigios de su país.',
                            'Reino Unido: no se ven afectados los derechos que le reconoce la Consumer Rights Act 2015.',
                            'Brasil: se aplica el Código de Defensa del Consumidor (Ley 8.078/1990), incluido el derecho a desistir en un plazo de siete días desde una compra en línea.',
                            'Estados Unidos: nada de lo dispuesto en estos términos supone la renuncia a los derechos que le otorgan las leyes de protección del consumidor de su estado.',
                            'Canadá: siguen aplicándose las leyes de protección del consumidor de su provincia, incluidas las de Quebec.',
                            'Japón: se aplican, cuando corresponda, la Ley de Contratos de Consumo y la Ley sobre Transacciones Comerciales Específicas; las cláusulas que excluyan nuestra responsabilidad en contra de ellas son nulas en esa medida.',
                            'Corea del Sur: se aplican la Ley de Protección del Consumidor en el Comercio Electrónico y la Ley de Regulación de Términos y Condiciones.',
                            'China continental: se aplican la Ley de Protección de los Derechos e Intereses de los Consumidores y la Ley de Comercio Electrónico.',
                            'Taiwán: se aplica la Ley de Protección del Consumidor.',
                        ],
                    },
                ],
            },
            {
                id: 'contact',
                heading: 'Contacto',
                body: ['Preguntas sobre estos términos: {contactEmail}.'],
            },
        ],
    },
    privacy: {
        title: 'Política de privacidad',
        summary:
            'Esta política explica qué datos personales trata {app}, con qué fines, con quién se comparten, durante cuánto tiempo se conservan y cómo puede ejercer sus derechos. Consta de una parte general y de secciones dedicadas a las leyes de determinados países y regiones.',
        sections: [
            {
                id: 'controller',
                heading: 'Quién es el responsable',
                body: [
                    'El responsable del tratamiento de sus datos personales es {operator}, {address}, {country}. Contacto para asuntos de privacidad: {privacyEmail}. Delegado de protección de datos: {dpo}.',
                ],
            },
            {
                id: 'data',
                heading: 'Los datos personales que tratamos',
                body: [
                    {
                        list: [
                            'Datos de la cuenta: nombre, dirección de correo electrónico, contraseña (almacenada solo como hash), idioma, plan, la fecha en que confirmó su correo y la versión de los términos que aceptó.',
                            'Datos de uso que usted crea: búsquedas guardadas y sus criterios, la configuración de alertas y resúmenes, las alertas y los resúmenes que se le envían, y las membresías e invitaciones de equipos (incluida la dirección de correo de la persona a la que invita).',
                            'Datos de facturación: los identificadores de cliente y de suscripción de Stripe, el plan, el estado y las fechas. Los datos de la tarjeta se introducen en las páginas de Stripe y nunca llegan a nosotros.',
                            'Datos técnicos: dirección IP, agente de usuario del navegador, la hora y la dirección de las solicitudes y los registros de errores, que se utilizan para la seguridad, la limitación de solicitudes y la resolución de problemas.',
                            'Datos almacenados en su navegador: consulte la política de cookies.',
                        ],
                    },
                    'No solicitamos datos de salud. No introduzca información sobre su salud ni sobre la de otras personas en los nombres o criterios de las búsquedas guardadas.',
                ],
            },
            {
                id: 'purposes',
                heading: 'Para qué los usamos y con qué base jurídica',
                body: [
                    {
                        list: [
                            'Para crear y gestionar su cuenta, enviar alertas y resúmenes, gestionar equipos y tramitar suscripciones: ejecución del contrato que tenemos con usted.',
                            'Para enviar correos del servicio, como la confirmación del correo electrónico y el restablecimiento de la contraseña: ejecución del contrato.',
                            'Para mantener la seguridad del servicio, prevenir abusos y corregir errores: nuestro interés legítimo en un servicio seguro y que funcione.',
                            'Para conservar los registros de facturación y fiscales: obligación legal.',
                            'Para recordar su idioma en este dispositivo: su consentimiento, que puede retirar en cualquier momento en las preferencias de cookies.',
                        ],
                    },
                    'No vendemos datos personales, no los utilizamos para publicidad dirigida y no tomamos decisiones automatizadas que produzcan efectos jurídicos sobre usted o le afecten significativamente de modo similar.',
                ],
            },
            {
                id: 'registry-people',
                heading: 'Personas mencionadas en los registros',
                body: [
                    'Los registros publican fichas que pueden incluir los nombres y los datos de contacto profesional de investigadores y contactos de los estudios. Importamos estas fichas de los registros indicados en la página de fuentes de datos, conservamos la ficha tal como se publicó como copia de la fuente, y no mostramos esos datos personales en la aplicación ni los utilizamos para contactar a nadie. Nuestra base jurídica es nuestro interés legítimo en ofrecer un índice exacto de los datos públicos de los registros. Si usted aparece mencionado en una ficha, puede ejercer los derechos descritos a continuación; las correcciones de la propia ficha deben enviarse también al registro que la publicó.',
                ],
            },
            {
                id: 'ai',
                heading: 'Resúmenes con IA',
                body: [
                    'Los resúmenes con IA los redacta un proveedor externo de modelos de lenguaje. Solo le enviamos hechos públicos de los registros sobre los estudios que cambiaron, nunca su nombre, su dirección de correo ni los datos de su cuenta. Los resúmenes se almacenan en caché y pueden reutilizarse para otros usuarios que siguen el mismo estudio.',
                ],
            },
            {
                id: 'recipients',
                heading: 'Quién recibe sus datos',
                body: [
                    'Solo compartimos datos personales con proveedores de servicios que los tratan siguiendo nuestras instrucciones y en virtud de contratos que los protegen:',
                    {
                        list: [
                            'los proveedores de alojamiento y de bases de datos que ejecutan el servicio;',
                            'el proveedor de envío de correo electrónico que envía nuestros correos;',
                            'Stripe, para los pagos y las facturas (Stripe también actúa como responsable independiente de algunos datos de pago, conforme a su propia política de privacidad);',
                            'el proveedor de IA, que solo recibe hechos públicos de los registros, como se describe más arriba.',
                        ],
                    },
                    'También podemos comunicar datos cuando la ley lo exija, o para formular, ejercer o defender reclamaciones. La lista actualizada de proveedores y sus países está disponible previa solicitud en {privacyEmail}.',
                ],
            },
            {
                id: 'transfers',
                heading: 'Transferencias internacionales',
                body: [
                    'Nuestros proveedores pueden tratar datos fuera de su país. Cuando la ley lo exige, protegemos estas transferencias mediante una decisión de adecuación, cláusulas contractuales tipo u otro mecanismo reconocido por la ley, y puede solicitarnos una copia de las garantías en {privacyEmail}. Las secciones por país que figuran a continuación añaden lo que exigen leyes específicas.',
                ],
            },
            {
                id: 'retention',
                heading: 'Cuánto tiempo los conservamos',
                body: [
                    {
                        list: [
                            'Datos de la cuenta y de uso: mientras exista su cuenta. Después de que nos solicite eliminar su cuenta, los eliminamos o anonimizamos en un plazo de 30 días.',
                            'Registros de facturación: durante el plazo que exige la legislación fiscal y contable.',
                            'Registros técnicos: durante el breve plazo necesario para la seguridad y la resolución de problemas; después se eliminan.',
                            'Copias de seguridad: se sobrescriben en su ciclo normal.',
                        ],
                    },
                ],
            },
            {
                id: 'rights',
                heading: 'Sus derechos',
                body: [
                    'Según el lugar donde resida, puede solicitar el acceso, la rectificación, la supresión o una copia de sus datos personales, la limitación de su uso u oponerse a él, y retirar su consentimiento en cualquier momento sin que ello afecte al tratamiento anterior. Puede corregir su perfil y su idioma en la página de la cuenta. Para otras solicitudes, escriba a {privacyEmail}; es posible que necesitemos confirmar su identidad y responderemos en el plazo que fije la ley aplicable. También puede presentar una reclamación ante su autoridad de protección de datos.',
                ],
            },
            {
                id: 'security',
                heading: 'Seguridad',
                body: [
                    'Utilizamos conexiones cifradas, almacenamos las contraseñas solo como hashes, limitamos el acceso a los datos personales a las personas y sistemas que lo necesitan, y mantenemos separados los datos de cada equipo. Ningún sistema es completamente seguro; si una violación de seguridad le afecta, se lo notificaremos a usted y a las autoridades según lo exija la ley.',
                ],
            },
            {
                id: 'children',
                heading: 'Menores',
                body: ['El servicio no está destinado a menores de {minimumAge} años. Si cree que un menor ha creado una cuenta, escriba a {privacyEmail} y la eliminaremos.'],
            },
            {
                id: 'eu',
                heading: 'Unión Europea y Espacio Económico Europeo (RGPD)',
                body: [
                    'Las bases jurídicas indicadas son las del artículo 6, apartado 1, del Reglamento General de Protección de Datos: letra b) contrato, letra c) obligación legal, letra f) intereses legítimos y letra a) consentimiento. Cuando nos basamos en intereses legítimos, puede oponerse en cualquier momento. Nuestro representante en la Unión conforme al artículo 27 es {euRepresentative}.',
                    'Tiene derecho de acceso, rectificación, supresión, limitación del tratamiento, portabilidad y oposición (artículos 15 a 21) y puede presentar una reclamación ante la autoridad de control del Estado miembro en el que resida o trabaje; en España, la Agencia Española de Protección de Datos (AEPD). El almacenamiento opcional en el navegador solo se utiliza con su consentimiento, como exige la normativa sobre privacidad electrónica (ePrivacy).',
                ],
            },
            {
                id: 'uk',
                heading: 'Reino Unido (UK GDPR)',
                body: [
                    'El UK GDPR y la Data Protection Act 2018 le otorgan los mismos derechos descritos para la Unión Europea, y las Privacy and Electronic Communications Regulations regulan el almacenamiento en el navegador. Nuestro representante en el Reino Unido es {ukRepresentative}. Puede presentar una reclamación ante la Information Commissioner’s Office (ico.org.uk).',
                ],
            },
            {
                id: 'brazil',
                heading: 'Brasil (LGPD)',
                body: [
                    'Conforme a la Ley General de Protección de Datos Personales (Ley 13.709/2018), tratamos datos para la ejecución de un contrato, el cumplimiento de una obligación legal, nuestro interés legítimo y, para el almacenamiento opcional en el navegador, su consentimiento (artículo 7). Nuestro encargado de protección de datos (encarregado) es {dpo}, a quien puede contactar en {privacyEmail}.',
                    'Conforme al artículo 18, puede solicitar la confirmación de que tratamos sus datos, el acceso a ellos, su corrección, la anonimización, el bloqueo o la eliminación de datos innecesarios, la portabilidad, información sobre las entidades con las que compartimos datos y sobre la posibilidad de no otorgar el consentimiento, y la revocación del consentimiento. También puede presentar una petición ante la Autoridad Nacional de Protección de Datos (ANPD). Las transferencias internacionales se rigen por el artículo 33 y las cláusulas contractuales tipo de la ANPD.',
                ],
            },
            {
                id: 'united-states',
                heading: 'Estados Unidos (California y otros estados)',
                body: [
                    'Conforme a la Ley de Privacidad del Consumidor de California (CCPA), modificada por la CPRA, las categorías de información personal que recopilamos en los últimos 12 meses son identificadores (nombre, correo electrónico, dirección IP), información comercial (plan y suscripción), actividad en internet (solicitudes al servicio) y el contenido de sus búsquedas guardadas. Las recopilamos de usted y de su dispositivo para los fines indicados más arriba y las conservamos durante los plazos indicados más arriba.',
                    'No vendemos ni compartimos información personal para publicidad conductual entre contextos, y no utilizamos información personal sensible para inferir características sobre usted. Respetamos las señales de Global Privacy Control como una solicitud de exclusión voluntaria (opt-out).',
                    'Los residentes de California, y los de otros estados con leyes integrales de privacidad (como Virginia, Colorado, Connecticut, Utah, Texas y Oregón), pueden solicitar conocer, acceder, corregir y eliminar su información personal y obtener una copia portable, a través de {privacyEmail} o de un agente autorizado. No le discriminaremos por ejercer estos derechos. Si rechazamos una solicitud, puede apelar respondiendo a nuestra respuesta; si la apelación se deniega, puede contactar con el fiscal general de su estado.',
                ],
            },
            {
                id: 'canada',
                heading: 'Canadá (PIPEDA)',
                body: [
                    'Tratamos la información personal conforme a la Ley de Protección de la Información Personal y los Documentos Electrónicos (PIPEDA) y, para los residentes de Quebec, la Ley sobre la protección de la información personal en el sector privado, modificada por la Ley 25. La persona responsable de la información personal es {dpo}. Puede acceder a su información y corregirla, y presentar una reclamación ante la Oficina del Comisionado de Privacidad de Canadá o, en Quebec, ante la Commission d’accès à l’information.',
                ],
            },
            {
                id: 'japan',
                heading: 'Japón (APPI)',
                body: [
                    'Tratamos la información personal conforme a la Ley de Protección de la Información Personal para los fines de uso indicados más arriba. No proporcionamos datos personales a terceros, salvo a proveedores de servicios a los que se encomienda su tratamiento, cuando lo exija la ley o con su consentimiento.',
                    'Cuando los datos personales son tratados por proveedores de otros países, nos aseguramos de que adopten medidas equivalentes a las exigidas por la Ley; previa solicitud, le informaremos sobre dichas medidas y los países de que se trate. Puede solicitar la divulgación, corrección, suspensión del uso o eliminación de los datos personales conservados y de los registros de su comunicación a terceros escribiendo a {privacyEmail}. También puede contactar con la Comisión de Protección de la Información Personal.',
                ],
            },
            {
                id: 'korea',
                heading: 'Corea del Sur (PIPA)',
                body: [
                    'Conforme a la Ley de Protección de la Información Personal, los elementos recopilados, los fines, los plazos de conservación y los destinatarios son los indicados más arriba. La información personal se destruye sin demora cuando finaliza su plazo de conservación o se cumple su finalidad, mediante la eliminación permanente de los archivos electrónicos.',
                    'Encomendamos el tratamiento a los proveedores de alojamiento, correo electrónico, pagos e IA indicados más arriba, algunos de los cuales se encuentran fuera de Corea. Sus nombres, países, los elementos transferidos y el momento y el método de la transferencia están disponibles previa solicitud en {privacyEmail}; puede negarse a la transferencia al extranjero, pero en ese caso no podrá prestarse el servicio.',
                    'Puede solicitar el acceso, la corrección, la eliminación o la suspensión del tratamiento. Nuestro responsable de privacidad es {dpo} y nuestro agente nacional es {koreaAgent}. Puede solicitar ayuda a la Comisión de Protección de la Información Personal, al Comité de Mediación de Controversias sobre Información Personal (kopico.go.kr) o al centro de denuncias de privacidad de KISA (privacy.kisa.or.kr, teléfono 118).',
                ],
            },
            {
                id: 'china',
                heading: 'China continental (PIPL)',
                body: [
                    'Tratamos la información personal conforme a la Ley de Protección de la Información Personal, sobre la base de que es necesaria para celebrar y ejecutar el contrato con usted, o con su consentimiento. Nuestro representante en China continental conforme al artículo 53 es {chinaRepresentative}.',
                    'Su información personal es almacenada y tratada por proveedores ubicados fuera de China continental. Antes de dicha transferencia, le pediremos su consentimiento específico cuando la ley lo exija y, previa solicitud, le indicaremos el nombre y los datos de contacto de cada destinatario en el extranjero, los fines, los tipos de información y cómo puede ejercer sus derechos frente a ellos.',
                    'Puede acceder a su información, copiarla, corregirla, completarla y eliminarla, pedirnos que le expliquemos nuestras normas de tratamiento, solicitar su transferencia a otro responsable cuando se cumplan las condiciones, y retirar su consentimiento. Escriba a {privacyEmail}. También puede presentar una reclamación ante la Administración del Ciberespacio de China u otra autoridad competente.',
                ],
            },
            {
                id: 'taiwan',
                heading: 'Taiwán (PDPA)',
                body: [
                    'Conforme a la Ley de Protección de Datos Personales, {operator} recopila los datos descritos más arriba con el fin de prestar un servicio en línea, gestionar contratos y relaciones con clientes, y garantizar la seguridad de la información. Se utilizan mientras exista su cuenta, en los países en los que operamos nosotros y nuestros proveedores, por nosotros y por los proveedores indicados más arriba.',
                    'Conforme al artículo 3, puede solicitar consultar sus datos, obtener copias de ellos, completarlos o corregirlos, y pedirnos que dejemos de recopilarlos, tratarlos o utilizarlos, o que los eliminemos. Los datos de la cuenta son necesarios para usar el servicio; sin ellos no podemos crear una cuenta.',
                ],
            },
            {
                id: 'latin-america',
                heading: 'América Latina hispanohablante',
                body: [
                    'Esta política sirve también como aviso de privacidad exigido por las leyes de protección de datos de los países de América Latina, como la Ley Federal de Protección de Datos Personales en Posesión de los Particulares de México, la Ley 25.326 de Argentina, la Ley 1581 de 2012 de Colombia y la Ley 21.719 de Chile.',
                    'Puede ejercer sus derechos de acceso, rectificación, cancelación y oposición (derechos ARCO), y cualquier otro derecho que le otorgue su ley, escribiendo a {privacyEmail} con su nombre, el derecho que desea ejercer y una copia de un documento de identidad si no podemos verificar su identidad de otro modo. También puede contactar con la autoridad de protección de datos de su país, como la Agencia de Acceso a la Información Pública (AAIP) de Argentina o la Superintendencia de Industria y Comercio (SIC) de Colombia.',
                ],
            },
            {
                id: 'changes',
                heading: 'Cambios en esta política',
                body: ['Publicaremos aquí cualquier cambio con una nueva fecha de versión y le informaremos de los cambios sustanciales por correo electrónico o en la aplicación antes de que entren en vigor.'],
            },
        ],
    },
    cookies: {
        title: 'Política de cookies',
        summary:
            '{app} utiliza solo unas pocas cookies y elementos de almacenamiento del navegador. Los elementos esenciales hacen que el servicio funcione y lo mantienen seguro; el elemento opcional solo se utiliza si usted lo permite. No utilizamos cookies analíticas, publicitarias ni de seguimiento.',
        sections: [
            {
                id: 'what',
                heading: 'Qué almacenamos en su navegador',
                body: [
                    {
                        list: [
                            'Esencial — token de inicio de sesión (almacenamiento del navegador "ctw.token"): mantiene su sesión iniciada hasta que la cierre o el token caduque.',
                            'Esenciales — cookies de sesión y de seguridad (la cookie de sesión y "XSRF-TOKEN"): las establece el servidor para proteger las solicitudes contra la falsificación; caducan al finalizar la sesión del navegador o en un plazo de dos horas.',
                            'Esencial — elección de cookies (almacenamiento del navegador "ctw.consent"): recuerda la elección que haga aquí para no volver a preguntarle.',
                            'Opcional, de preferencias — idioma (almacenamiento del navegador "ctw.locale"): recuerda el idioma que eligió en este dispositivo. Sin él, la aplicación sigue el idioma de su navegador o, una vez que inicie sesión, el idioma guardado en su cuenta.',
                            'Opcional, preferencias — tema de color (almacenamiento del navegador "ctw.theme"): recuerda si elegiste el tema claro u oscuro en este dispositivo. Sin él, el sitio sigue la configuración de tu dispositivo.',
                        ],
                    },
                ],
            },
            {
                id: 'third-parties',
                heading: 'Terceros',
                body: [
                    'Las páginas de {app} no cargan scripts, fuentes ni rastreadores de terceros. Cuando paga un plan, se le redirige a las páginas de pago y facturación de Stripe, que establecen sus propias cookies conforme a la política de cookies de Stripe.',
                ],
            },
            {
                id: 'choices',
                heading: 'Sus opciones',
                body: [
                    'Puede permitir o rechazar el elemento opcional en cualquier momento en esta página; si lo rechaza, se elimina de su navegador. Una señal de Global Privacy Control enviada por su navegador se trata como un rechazo hasta que elija otra cosa aquí. También puede eliminar las cookies y el almacenamiento del navegador en la configuración de su navegador, pero los elementos esenciales son necesarios para iniciar sesión.',
                    'Preguntas: {privacyEmail}.',
                ],
            },
        ],
    },
};

export default es;
