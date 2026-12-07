import type { LegalDocuments } from '@/legal';

/**
 * Brazilian Portuguese translation of the terms of use, privacy policy and cookie policy in en.ts.
 * It keeps the same documents, section ids, block shapes and placeholders as the English source
 * (legal.spec.ts checks it). Placeholders such as {operator} are filled from GET /api/legal.
 */
const ptBR: LegalDocuments = {
    terms: {
        title: 'Termos de uso',
        summary:
            'Estes termos regem o seu uso do {app}, um serviço que coleta registros públicos de ensaios clínicos, permite pesquisá-los e envia alertas e digests sobre mudanças. Leia-os em conjunto com a política de privacidade.',
        sections: [
            {
                id: 'operator',
                heading: 'Quem fornece o serviço',
                body: [
                    'O {app} é fornecido por {operator}, {address}, {country} (registro: {registration}). Você pode entrar em contato conosco pelo e-mail {contactEmail}.',
                    'Ao criar uma conta, você aceita estes termos (versão {version}). Se não os aceitar, não utilize o serviço.',
                ],
            },
            {
                id: 'not-advice',
                heading: 'Dados de registro não são aconselhamento médico',
                body: [
                    'O serviço exibe informações que registros como o ClinicalTrials.gov publicam sobre estudos clínicos. Ele não recomenda nenhum tratamento ou estudo e não decide se alguém é elegível para participar.',
                    'Os registros podem estar incompletos, desatualizados ou incorretos, e podem mudar depois que os importamos. Sempre confira o registro na base de origem e converse com um profissional de saúde qualificado e com a equipe do estudo antes de tomar qualquer decisão sobre saúde.',
                    'Os digests com IA são gerados por um modelo de linguagem a partir de fatos públicos dos registros. Eles podem conter erros ou omissões; cada digest traz links para os registros em que se baseia, para que você possa conferi-lo.',
                ],
            },
            {
                id: 'eligibility',
                heading: 'Quem pode usar o serviço',
                body: [
                    'Você deve ter pelo menos {minimumAge} anos e ser capaz de celebrar um contrato vinculante segundo a lei aplicável a você. O serviço destina-se a uso profissional e informativo.',
                    'Se você usar o serviço em nome de uma organização, confirma que pode aceitar estes termos em nome dela.',
                ],
            },
            {
                id: 'account',
                heading: 'Sua conta',
                body: [
                    'Forneça informações corretas, mantenha sua senha em sigilo e nos avise pelo e-mail {contactEmail} se achar que outra pessoa usou sua conta. Você é responsável pelas atividades realizadas com sua conta, salvo se resultarem de falha nossa em protegê-la.',
                    'Os proprietários de equipe decidem quem é convidado para sua equipe. Os membros podem ver as pesquisas salvas e os digests compartilhados da equipe.',
                ],
            },
            {
                id: 'acceptable-use',
                heading: 'Uso aceitável',
                body: [
                    'Você concorda em não:',
                    {
                        list: [
                            'usar o serviço em violação de qualquer lei, ou dos termos ou licenças dos registros cujos dados ele exibe;',
                            'copiar ou extrair dados de registros em massa por meio do serviço, nem exceder os limites de requisições da API;',
                            'tentar acessar contas, equipes ou dados que não sejam seus, nem contornar medidas de segurança ou limites de uso;',
                            'interferir no serviço, por exemplo enviando código malicioso ou sobrecarregando-o;',
                            'apresentar o conteúdo do serviço como aconselhamento médico ou como decisão sobre a elegibilidade de uma pessoa para um estudo.',
                        ],
                    },
                    'Podemos suspender ou encerrar uma conta que viole estas regras, mediante aviso prévio quando a lei o exigir.',
                ],
            },
            {
                id: 'registry-data',
                heading: 'Dados de registro e licenças',
                body: [
                    'Cada registro publica seus dados segundo seus próprios termos. A página de fontes de dados lista os registros, suas licenças e a atribuição que exigem.',
                    'Não reivindicamos a titularidade dos dados de registro. O uso que você fizer deles fora do serviço é regido pelos termos do respectivo registro.',
                ],
            },
            {
                id: 'plans',
                heading: 'Planos, pagamento e cancelamento',
                body: [
                    'A pesquisa, os detalhes dos estudos, o histórico de mudanças e os alertas básicos são gratuitos. Os planos pagos acrescentam recursos como digests com IA e espaços de trabalho para equipes; seus preços são exibidos na página de preços em dólares americanos por mês, acrescidos dos tributos aplicáveis.',
                    'Os pagamentos são processados pela Stripe. Os planos pagos são renovados mensalmente até serem cancelados. Você pode cancelar a qualquer momento pela sua conta; o plano permanece ativo até o fim do período já pago e não é renovado depois disso.',
                    'Podemos alterar os preços para períodos futuros. Avisaremos você com antecedência, e você poderá cancelar antes que o novo preço passe a valer.',
                    'Quando a lei do seu país conceder aos consumidores um direito de arrependimento ou de reembolso, esse direito fica preservado. Caso contrário, os pagamentos referentes a um período já iniciado não são reembolsados.',
                ],
            },
            {
                id: 'availability',
                heading: 'Disponibilidade e alterações do serviço',
                body: [
                    'Trabalhamos para manter o serviço disponível e os dados importados atualizados, mas não podemos garantir que ele seja ininterrupto, livre de erros ou completo. Os registros podem alterar ou interromper a publicação de dados sem aviso.',
                    'Podemos adicionar, alterar ou remover recursos. Se uma alteração reduzir de forma relevante um recurso pago que você esteja usando, avisaremos você, e você poderá cancelar.',
                ],
            },
            {
                id: 'liability',
                heading: 'Responsabilidade',
                body: [
                    'Na medida permitida pela lei, o serviço é fornecido "no estado em que se encontra" e não nos responsabilizamos por decisões tomadas com base em dados de registro ou em digests com IA, nem por danos indiretos ou consequenciais.',
                    'Nada nestes termos limita a responsabilidade que não pode ser limitada por lei, como a responsabilidade por morte ou lesão corporal causada por negligência, por fraude ou decorrente de normas cogentes de proteção do consumidor.',
                ],
            },
            {
                id: 'ownership',
                heading: 'Propriedade intelectual',
                body: [
                    'O software, o design e os textos do serviço pertencem a {operator} ou a seus licenciantes. Você mantém os direitos sobre o conteúdo que cria, como os nomes e critérios de suas pesquisas salvas, e nos autoriza a usá-lo somente para fornecer o serviço.',
                ],
            },
            {
                id: 'termination',
                heading: 'Encerramento do contrato',
                body: [
                    'Você pode deixar de usar o serviço a qualquer momento e solicitar a exclusão da sua conta escrevendo para {privacyEmail}. Podemos encerrar o contrato mediante aviso prévio razoável, ou imediatamente em caso de violação grave destes termos.',
                ],
            },
            {
                id: 'changes',
                heading: 'Alterações destes termos',
                body: [
                    'Podemos atualizar estes termos. Informaremos você sobre alterações relevantes por e-mail ou no aplicativo antes que entrem em vigor. Se não as aceitar, você poderá encerrar sua conta antes dessa data.',
                ],
            },
            {
                id: 'law',
                heading: 'Lei aplicável e seus direitos locais',
                body: [
                    'Estes termos são regidos pela lei de {governingLaw}. Se você for consumidor, continua protegido pelas normas cogentes do país onde reside e pode propor ação perante os tribunais desse país. Em particular:',
                    {
                        list: [
                            'Brasil: aplica-se o Código de Defesa do Consumidor (Lei nº 8.078/1990). Você pode desistir de uma compra on-line em até sete dias, com devolução dos valores pagos (art. 49), e propor ação no foro do seu domicílio (art. 101, I); cláusulas que atenuem indevidamente nossa responsabilidade são nulas (art. 51). Você também pode reclamar no Procon do seu estado ou na plataforma consumidor.gov.br.',
                            'União Europeia e Espaço Econômico Europeu: seus direitos previstos no direito do consumidor da UE, incluindo a Diretiva relativa aos Direitos dos Consumidores e a Diretiva sobre Conteúdos Digitais, não são afetados. Você também pode recorrer aos órgãos de resolução de litígios do seu país.',
                            'Reino Unido: seus direitos legais previstos no Consumer Rights Act 2015 não são afetados.',
                            'Estados Unidos: nada nestes termos implica renúncia a direitos que você tenha segundo as leis de proteção do consumidor do seu estado.',
                            'Canadá: as leis de proteção do consumidor da sua província, incluindo as de Quebec, continuam a ser aplicáveis.',
                            'Japão: aplicam-se, quando pertinentes, a Lei de Contratos de Consumo e a Lei sobre Transações Comerciais Específicas; as cláusulas que excluam nossa responsabilidade em desacordo com elas são inválidas nessa medida.',
                            'Coreia do Sul: aplicam-se a Lei de Proteção do Consumidor no Comércio Eletrônico e a Lei de Regulação de Termos e Condições.',
                            'China continental: aplicam-se a Lei de Proteção dos Direitos e Interesses do Consumidor e a Lei de Comércio Eletrônico.',
                            'Taiwan: aplica-se a Lei de Proteção do Consumidor.',
                            'América Latina de língua espanhola: aplica-se a lei de proteção do consumidor do seu país, como a Lei Federal de Proteção ao Consumidor do México ou a Lei nº 24.240 da Argentina.',
                        ],
                    },
                ],
            },
            {
                id: 'contact',
                heading: 'Contato',
                body: ['Dúvidas sobre estes termos: {contactEmail}.'],
            },
        ],
    },
    privacy: {
        title: 'Política de privacidade',
        summary:
            'Esta política explica quais dados pessoais o {app} trata, por quê, com quem são compartilhados, por quanto tempo são mantidos e como você pode exercer seus direitos. Ela tem uma parte geral e seções dedicadas às leis de países e regiões específicos.',
        sections: [
            {
                id: 'controller',
                heading: 'Quem é o responsável',
                body: [
                    'O controlador dos seus dados pessoais é {operator}, {address}, {country}. Contato para assuntos de privacidade: {privacyEmail}. Encarregado pelo tratamento de dados pessoais: {dpo}.',
                ],
            },
            {
                id: 'data',
                heading: 'Os dados pessoais que tratamos',
                body: [
                    {
                        list: [
                            'Dados da conta: nome, endereço de e-mail, senha (armazenada apenas como hash), idioma, plano, a data em que você confirmou seu e-mail e a versão dos termos que você aceitou.',
                            'Dados de uso criados por você: pesquisas salvas e seus critérios, configurações de alertas e digests, os alertas e digests enviados a você, e participações e convites de equipes (incluindo o endereço de e-mail de uma pessoa que você convidar).',
                            'Dados de cobrança: os identificadores de cliente e de assinatura na Stripe, plano, status e datas. Os dados do cartão são informados nas páginas da Stripe e nunca chegam até nós.',
                            'Dados técnicos: endereço IP, user agent do navegador, horário e endereço das requisições e registros de erros, usados para segurança, limitação de requisições e solução de problemas.',
                            'Dados armazenados no seu navegador: consulte a política de cookies.',
                        ],
                    },
                    'Não solicitamos dados de saúde. Não insira informações sobre a sua saúde ou a de outras pessoas nos nomes ou critérios de pesquisas salvas.',
                ],
            },
            {
                id: 'purposes',
                heading: 'Para que os usamos e com qual base legal',
                body: [
                    {
                        list: [
                            'Para criar e manter sua conta, enviar alertas e digests, operar equipes e processar assinaturas: execução do nosso contrato com você.',
                            'Para enviar e-mails do serviço, como confirmação de e-mail e redefinição de senha: execução do contrato.',
                            'Para manter o serviço seguro, prevenir abusos e corrigir erros: nosso legítimo interesse em um serviço seguro e em funcionamento.',
                            'Para manter registros de cobrança e fiscais: cumprimento de obrigação legal.',
                            'Para lembrar seu idioma neste dispositivo: seu consentimento, que você pode revogar a qualquer momento nas preferências de cookies.',
                        ],
                    },
                    'Não vendemos dados pessoais, não os usamos para publicidade direcionada e não tomamos decisões sobre você por meios automatizados que produzam efeitos jurídicos ou efeitos similarmente significativos.',
                ],
            },
            {
                id: 'registry-people',
                heading: 'Pessoas mencionadas em registros de estudos',
                body: [
                    'Os registros publicam dados que podem incluir nomes e contatos profissionais de pesquisadores e de contatos dos estudos. Importamos esses dados dos registros listados na página de fontes de dados, mantemos o registro como foi publicado, como cópia da fonte, e não exibimos esses dados pessoais no aplicativo nem os usamos para contatar ninguém. Nossa base legal é o nosso legítimo interesse em oferecer um índice preciso de dados públicos de registro. Se você for mencionado em um registro, poderá exercer os direitos descritos abaixo; correções do próprio registro também devem ser enviadas ao registro que o publicou.',
                ],
            },
            {
                id: 'ai',
                heading: 'Digests com IA',
                body: [
                    'Os digests com IA são redigidos por um fornecedor externo de modelo de linguagem. Enviamos a ele apenas fatos públicos dos registros sobre os estudos que mudaram, nunca seu nome, endereço de e-mail ou dados da sua conta. Os resumos são armazenados em cache e podem ser reutilizados para outros usuários que acompanham o mesmo estudo.',
                ],
            },
            {
                id: 'recipients',
                heading: 'Quem recebe seus dados',
                body: [
                    'Compartilhamos dados pessoais apenas com prestadores de serviço que os tratam conforme nossas instruções e sob contratos que os protegem:',
                    {
                        list: [
                            'provedores de hospedagem e de banco de dados que executam o serviço;',
                            'o provedor de envio de e-mails que entrega nossos e-mails;',
                            'a Stripe, para pagamentos e faturas (a Stripe também atua como controladora independente de alguns dados de pagamento, segundo sua própria política de privacidade);',
                            'o provedor de IA, que recebe apenas fatos públicos dos registros, conforme descrito acima.',
                        ],
                    },
                    'Também podemos divulgar dados quando a lei o exigir, ou para o exercício regular de direitos e para estabelecer ou defender pretensões em processos judiciais, administrativos ou arbitrais. A lista atualizada de prestadores e de seus países está disponível mediante solicitação pelo e-mail {privacyEmail}.',
                ],
            },
            {
                id: 'transfers',
                heading: 'Transferências internacionais',
                body: [
                    'Nossos prestadores podem tratar dados fora do seu país. Quando a lei o exigir, protegemos essas transferências com uma decisão de adequação, cláusulas contratuais padrão ou outro mecanismo reconhecido por lei, e você pode nos pedir uma cópia das salvaguardas pelo e-mail {privacyEmail}. As seções por país abaixo acrescentam o que leis específicas exigem.',
                ],
            },
            {
                id: 'retention',
                heading: 'Por quanto tempo os mantemos',
                body: [
                    {
                        list: [
                            'Dados da conta e de uso: enquanto sua conta existir. Depois que você solicitar a exclusão da sua conta, nós os excluímos ou anonimizamos em até 30 dias.',
                            'Registros de cobrança: pelo prazo exigido pela legislação tributária e contábil.',
                            'Logs técnicos: por um curto período necessário para segurança e solução de problemas; depois, são excluídos.',
                            'Backups: sobrescritos em seu ciclo normal.',
                        ],
                    },
                ],
            },
            {
                id: 'rights',
                heading: 'Seus direitos',
                body: [
                    'Dependendo de onde você mora, você pode solicitar acesso, correção, exclusão ou uma cópia dos seus dados pessoais, solicitar a restrição do seu uso ou opor-se a ele, e revogar o consentimento a qualquer momento, sem afetar o tratamento realizado anteriormente. Você pode corrigir seu perfil e seu idioma na página da conta. Para outras solicitações, escreva para {privacyEmail}; poderemos precisar confirmar sua identidade e responderemos no prazo fixado pela lei aplicável. Você também pode apresentar reclamação à autoridade de proteção de dados.',
                ],
            },
            {
                id: 'security',
                heading: 'Segurança',
                body: [
                    'Usamos conexões criptografadas, armazenamos senhas apenas como hashes, limitamos o acesso a dados pessoais às pessoas e sistemas que precisam dele e mantemos os dados de cada equipe separados. Nenhum sistema é completamente seguro; se um incidente de segurança afetar você, notificaremos você e as autoridades conforme exigido por lei.',
                ],
            },
            {
                id: 'children',
                heading: 'Crianças e adolescentes',
                body: ['O serviço não se destina a pessoas com menos de {minimumAge} anos. Se você acreditar que uma criança ou adolescente criou uma conta, escreva para {privacyEmail} e nós a excluiremos.'],
            },
            {
                id: 'eu',
                heading: 'União Europeia e Espaço Econômico Europeu (RGPD)',
                body: [
                    'As bases legais acima são as do artigo 6.º, n.º 1, alíneas b) execução de contrato, c) obrigação jurídica, f) interesses legítimos e a) consentimento, do Regulamento Geral sobre a Proteção de Dados. Quando nos baseamos em interesses legítimos, você pode se opor a qualquer momento. Nosso representante na União nos termos do artigo 27 é {euRepresentative}.',
                    'Você tem os direitos de acesso, retificação, apagamento, limitação do tratamento, portabilidade e oposição (artigos 15 a 21) e pode apresentar reclamação à autoridade de controle do Estado-Membro em que reside ou trabalha. O armazenamento opcional no navegador só é usado com seu consentimento, conforme exigem as regras de privacidade eletrônica (ePrivacy).',
                ],
            },
            {
                id: 'uk',
                heading: 'Reino Unido (UK GDPR)',
                body: [
                    'O UK GDPR e o Data Protection Act 2018 conferem a você os mesmos direitos descritos para a União Europeia, e as Privacy and Electronic Communications Regulations regem o armazenamento no navegador. Nosso representante no Reino Unido é {ukRepresentative}. Você pode apresentar reclamação ao Information Commissioner’s Office (ico.org.uk).',
                ],
            },
            {
                id: 'brazil',
                heading: 'Brasil (LGPD)',
                body: [
                    'Nos termos da Lei Geral de Proteção de Dados Pessoais (Lei nº 13.709/2018), tratamos dados para a execução de contrato, o cumprimento de obrigação legal ou regulatória, o atendimento de nosso legítimo interesse e, para o armazenamento opcional no navegador, mediante o seu consentimento (art. 7º). Nosso encarregado pelo tratamento de dados pessoais é {dpo}, que pode ser contatado pelo e-mail {privacyEmail}.',
                    'Nos termos do art. 18, você pode solicitar a confirmação da existência de tratamento; o acesso aos dados; a correção; a anonimização, o bloqueio ou a eliminação de dados desnecessários; a portabilidade; informações sobre as entidades com as quais compartilhamos dados e sobre a possibilidade de não fornecer consentimento; e a revogação do consentimento. Você também pode peticionar à Autoridade Nacional de Proteção de Dados (ANPD). As transferências internacionais observam o art. 33 e as cláusulas-padrão contratuais da ANPD.',
                ],
            },
            {
                id: 'united-states',
                heading: 'Estados Unidos (Califórnia e outros estados)',
                body: [
                    'Nos termos do California Consumer Privacy Act, conforme alterado pelo CPRA, as categorias de informações pessoais que coletamos nos últimos 12 meses são identificadores (nome, e-mail, endereço IP), informações comerciais (plano e assinatura), atividade na internet (requisições ao serviço) e o conteúdo das suas pesquisas salvas. Coletamos essas informações de você e do seu dispositivo para as finalidades listadas acima e as mantemos pelos prazos indicados acima.',
                    'Não vendemos nem compartilhamos informações pessoais para publicidade comportamental entre contextos (cross-context behavioral advertising) e não usamos informações pessoais sensíveis para inferir características sobre você. Respeitamos os sinais Global Privacy Control como uma solicitação de exclusão (opt-out).',
                    'Os residentes da Califórnia, e os residentes de outros estados com leis abrangentes de privacidade (como Virgínia, Colorado, Connecticut, Utah, Texas e Oregon), podem solicitar saber, acessar, corrigir e excluir suas informações pessoais e obter uma cópia portátil delas, pelo e-mail {privacyEmail} ou por meio de um agente autorizado. Não discriminaremos você por exercer esses direitos. Se recusarmos uma solicitação, você pode recorrer respondendo à nossa resposta; se o recurso for negado, você pode contatar o procurador-geral (attorney general) do seu estado.',
                ],
            },
            {
                id: 'canada',
                heading: 'Canadá (PIPEDA)',
                body: [
                    'Tratamos informações pessoais nos termos da Personal Information Protection and Electronic Documents Act e, para residentes de Quebec, da Lei sobre a proteção de informações pessoais no setor privado (Loi sur la protection des renseignements personnels dans le secteur privé), conforme alterada pela Lei 25. O responsável pelas informações pessoais é {dpo}. Você pode acessar e corrigir suas informações e apresentar reclamação ao Office of the Privacy Commissioner of Canada ou, em Quebec, à Commission d’accès à l’information.',
                ],
            },
            {
                id: 'japan',
                heading: 'Japão (APPI)',
                body: [
                    'Tratamos informações pessoais nos termos da Lei de Proteção de Informações Pessoais (Act on the Protection of Personal Information) para as finalidades de uso indicadas acima. Não fornecemos dados pessoais a terceiros, exceto a prestadores de serviço aos quais confiamos seu tratamento, quando exigido por lei ou com o seu consentimento.',
                    'Quando dados pessoais forem tratados por prestadores em outros países, garantimos que eles adotem medidas equivalentes às exigidas pela Lei; mediante solicitação, informaremos você sobre essas medidas e os países envolvidos. Você pode solicitar a divulgação, a correção, a suspensão do uso ou a exclusão dos dados pessoais retidos e dos registros de fornecimento a terceiros escrevendo para {privacyEmail}. Você também pode contatar a Comissão de Proteção de Informações Pessoais (Personal Information Protection Commission).',
                ],
            },
            {
                id: 'korea',
                heading: 'Coreia do Sul (PIPA)',
                body: [
                    'Nos termos da Lei de Proteção de Informações Pessoais (Personal Information Protection Act), os itens coletados, as finalidades, os prazos de retenção e os destinatários são os indicados acima. As informações pessoais são destruídas sem demora quando termina seu prazo de retenção ou quando sua finalidade é alcançada, por meio da exclusão permanente dos arquivos eletrônicos.',
                    'Confiamos o tratamento aos provedores de hospedagem, e-mail, pagamento e IA listados acima, alguns dos quais estão localizados fora da Coreia. Seus nomes, países, os itens transferidos e o momento e a forma da transferência estão disponíveis mediante solicitação pelo e-mail {privacyEmail}; você pode recusar a transferência ao exterior, mas, nesse caso, o serviço não poderá ser prestado.',
                    'Você pode solicitar acesso, correção, exclusão ou suspensão do tratamento. Nosso responsável pela privacidade é {dpo}, e nosso agente local é {koreaAgent}. Você pode buscar ajuda junto à Comissão de Proteção de Informações Pessoais (Personal Information Protection Commission), ao Comitê de Mediação de Litígios sobre Informações Pessoais (kopico.go.kr) ou à central de denúncias de privacidade da KISA (privacy.kisa.or.kr, telefone 118).',
                ],
            },
            {
                id: 'china',
                heading: 'China continental (PIPL)',
                body: [
                    'Tratamos informações pessoais nos termos da Lei de Proteção de Informações Pessoais (Personal Information Protection Law), com base em que o tratamento é necessário para celebrar e executar o contrato com você, ou com o seu consentimento. Nosso representante na China continental nos termos do artigo 53 é {chinaRepresentative}.',
                    'Suas informações pessoais são armazenadas e tratadas por prestadores fora da China continental. Antes dessa transferência, solicitaremos seu consentimento específico quando a lei o exigir e, mediante solicitação, informaremos o nome e os dados de contato de cada destinatário no exterior, as finalidades, os tipos de informação e como você pode exercer seus direitos perante eles.',
                    'Você pode acessar, copiar, corrigir, complementar e excluir suas informações, pedir que expliquemos nossas regras de tratamento, solicitar a transferência para outro agente de tratamento quando as condições forem atendidas e revogar o consentimento. Escreva para {privacyEmail}. Você também pode apresentar reclamação à Administração do Ciberespaço da China (Cyberspace Administration of China) ou a outra autoridade competente.',
                ],
            },
            {
                id: 'taiwan',
                heading: 'Taiwan (PDPA)',
                body: [
                    'Nos termos da Lei de Proteção de Dados Pessoais (Personal Data Protection Act), {operator} coleta os dados descritos acima para as finalidades de fornecer um serviço on-line, gerenciar contratos e relações com clientes e garantir a segurança da informação. Eles são usados durante a vigência da sua conta, nos países onde nós e nossos prestadores operamos, por nós e pelos prestadores listados acima.',
                    'Nos termos do artigo 3, você pode solicitar a consulta, a obtenção de cópias, a complementação ou a correção dos seus dados, e pedir que deixemos de coletá-los, tratá-los ou usá-los, ou que os excluamos. Os dados da conta são necessários para usar o serviço; sem eles, não podemos criar uma conta.',
                ],
            },
            {
                id: 'latin-america',
                heading: 'América Latina de língua espanhola',
                body: [
                    'Esta política também serve como o aviso de privacidade exigido pelas leis de proteção de dados de países latino-americanos, como a Lei Federal de Proteção de Dados Pessoais em Posse de Particulares do México, a Lei nº 25.326 da Argentina, a Lei nº 1.581 de 2012 da Colômbia e a Lei nº 21.719 do Chile.',
                    'Você pode exercer seus direitos de acesso, retificação, cancelamento e oposição (direitos ARCO), e quaisquer outros direitos que sua lei conceda, escrevendo para {privacyEmail} com seu nome, o direito que deseja exercer e uma cópia de um documento de identidade, caso não possamos verificar sua identidade de outra forma. Você também pode contatar a autoridade de proteção de dados do seu país, como a Agência de Acesso à Informação Pública da Argentina (AAIP) ou a Superintendência de Indústria e Comércio da Colômbia (SIC).',
                ],
            },
            {
                id: 'changes',
                heading: 'Alterações desta política',
                body: ['Publicaremos qualquer alteração aqui, com uma nova data de versão, e informaremos você sobre alterações relevantes por e-mail ou no aplicativo antes que entrem em vigor.'],
            },
        ],
    },
    cookies: {
        title: 'Política de cookies',
        summary:
            'O {app} usa apenas alguns cookies e itens de armazenamento do navegador. Os itens essenciais fazem o serviço funcionar e o mantêm seguro; o item opcional só é usado se você permitir. Não usamos cookies de análise, publicidade ou rastreamento.',
        sections: [
            {
                id: 'what',
                heading: 'O que armazenamos no seu navegador',
                body: [
                    {
                        list: [
                            'Essencial — token de login (armazenamento do navegador "ctw.token"): mantém você conectado até que você saia ou o token expire.',
                            'Essenciais — cookies de sessão e de segurança (o cookie de sessão e "XSRF-TOKEN"): definidos pelo servidor para proteger as requisições contra falsificação; expiram quando a sessão do navegador termina ou em até duas horas.',
                            'Essencial — escolha de cookies (armazenamento do navegador "ctw.consent"): lembra a escolha que você fizer aqui, para não perguntarmos novamente.',
                            'Opcional, preferências — idioma (armazenamento do navegador "ctw.locale"): lembra o idioma que você escolheu neste dispositivo. Sem ele, o aplicativo segue o idioma do seu navegador ou, depois que você entrar, o idioma salvo na sua conta.',
                            'Opcional, preferências — tema de cores (armazenamento do navegador "ctw.theme"): lembra se você escolheu o tema claro ou escuro neste dispositivo. Sem ele, o site segue a configuração do seu dispositivo.',
                        ],
                    },
                ],
            },
            {
                id: 'third-parties',
                heading: 'Terceiros',
                body: [
                    'As páginas do {app} não carregam scripts, fontes ou rastreadores de terceiros. Quando você paga por um plano, é direcionado às páginas de checkout e de cobrança da Stripe, que definem seus próprios cookies segundo a política de cookies da Stripe.',
                ],
            },
            {
                id: 'choices',
                heading: 'Suas escolhas',
                body: [
                    'Você pode permitir ou recusar o item opcional a qualquer momento nesta página; ao recusá-lo, ele é removido do seu navegador. Um sinal Global Privacy Control enviado pelo seu navegador é tratado como recusa até que você escolha o contrário aqui. Você também pode excluir cookies e o armazenamento do navegador nas configurações do navegador, mas os itens essenciais são necessários para entrar.',
                    'Dúvidas: {privacyEmail}.',
                ],
            },
        ],
    },
};

export default ptBR;
