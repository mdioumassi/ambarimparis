<?php

/**
 * @file
 * Traduit en arabe l'interface, la configuration et les contenus.
 *
 * Les traductions sont indexées par le texte français : un texte modifié depuis
 * la rédaction de ce script est signalé comme non traduit. Rejouable : les
 * contenus déjà traduits sont laissés tels quels, mais les traductions de
 * configuration et d'interface sont réécrites avec celles de ce fichier.
 *
 * [À VALIDER] : traductions à faire relire par l'ambassade avant publication.
 *
 * Usage: drush php:script scripts/translate-arabic.php.
 */

use Drupal\Component\Serialization\Yaml;
use Drupal\field\Entity\FieldConfig;
use Drupal\language\ConfigurableLanguageManagerInterface;

$embassy = 'سفارة الجمهورية الإسلامية الموريتانية في فرنسا';
$check = '[يُرجى التأكيد]';

$ar = [
  // Site et navigation.
  'Ambassade de la République Islamique de Mauritanie en France' => $embassy,
  'سفارة الجمهورية الإسلامية الموريتانية في فرنسا' => 'Ambassade de la République Islamique de Mauritanie en France',
  'Accueil' => 'الرئيسية',
  'Contact' => 'اتصل بنا',
  'Actualités' => 'الأخبار',
  'Actualités & communiqués' => 'الأخبار والبيانات',
  'Démarches' => 'الإجراءات',
  'Démarches consulaires' => 'الإجراءات القنصلية',
  'Espace étudiants' => 'فضاء الطلاب',
  "L'Ambassade" => 'السفارة',
  'La Mauritanie' => 'موريتانيا',
  "L'ambassadeur" => 'السفير',
  "Présentation de l'ambassade" => 'تقديم السفارة',
  'Mentions légales' => 'الإشعارات القانونية',
  'Politique de confidentialité' => 'سياسة الخصوصية',
  "Déclaration d'accessibilité" => 'بيان إمكانية الوصول',
  'Plan du site' => 'خريطة الموقع',
  'Informations légales' => 'معلومات قانونية',
  'Menu principal' => 'القائمة الرئيسية',
  "Fil d'Ariane" => 'مسار التنقل',
  'Langue' => 'اللغة',

  // Accueil.
  'Vos démarches consulaires, simplifiées' => 'إجراءاتكم القنصلية بكل سهولة',
  'Visas, passeports, état civil : trouvez votre procédure et prenez rendez-vous en ligne.' => 'التأشيرات وجوازات السفر والحالة المدنية: ابحثوا عن الإجراء المناسب واحجزوا موعدًا عبر الإنترنت.',
  'Prendre rendez-vous' => 'حجز موعد',
  'Réservez un créneau au service consulaire' => 'احجزوا موعدًا لدى القسم القنصلي',
  'Demander un visa' => 'طلب تأشيرة',
  'Conditions, pièces à fournir et tarifs' => 'الشروط والوثائق المطلوبة والرسوم',
  'Passeport & CNI' => 'جواز السفر وبطاقة التعريف',
  'Renouvellement et première demande' => 'التجديد والطلب لأول مرة',
  'Accéder' => 'الدخول',
  'Toutes vos démarches' => 'جميع إجراءاتكم',
  'Chaque fiche détaille les pièces à fournir, les délais et les tarifs.' => 'توضّح كل بطاقة الوثائق المطلوبة والآجال والرسوم.',
  'Consulter la fiche' => 'عرض البطاقة',
  'Visas' => 'التأشيرات',
  'Court séjour, affaires, tourisme' => 'الإقامة القصيرة والأعمال والسياحة',
  'Passeports & CNI' => 'جوازات السفر وبطاقات التعريف',
  'Première demande et renouvellement' => 'الطلب لأول مرة والتجديد',
  'État civil' => 'الحالة المدنية',
  'Naissance, mariage, décès' => 'الولادة والزواج والوفاة',
  'Procurations & légalisations' => 'الوكالات والتصديقات',
  'Actes et signatures certifiés' => 'وثائق وتوقيعات مصدّقة',
  'Laissez-passer' => 'رخصة المرور',
  "Documents de voyage d'urgence" => 'وثائق السفر الطارئة',
  'Bourses, attestations, inscriptions' => 'المنح والإفادات والتسجيل',
  'Toutes les actualités' => 'جميع الأخبار',

  // Blocs : horaires, adresse, pied de page.
  '<p>Lundi – Vendredi : 9h30 – 16h30</p><p>Dépôt des dossiers : 9h30 – 12h30</p><p>Retrait des documents : 14h – 16h</p>' => '<p>من الاثنين إلى الجمعة: 9:30 – 16:30</p><p>إيداع الملفات: 9:30 – 12:30</p><p>استلام الوثائق: 14:00 – 16:00</p>',
  '<p>5 rue de Montevideo</p><p>75116 Paris</p><p>Métro : Rue de la Pompe (ligne 9)</p>' => '<p dir="ltr">5 rue de Montevideo</p><p dir="ltr">75116 Paris</p><p>المترو: Rue de la Pompe (الخط 9)</p>',
  '<p>contact@ambassade-mauritanie.fr</p><p>+33 1 XX XX XX XX</p><p><a href="/contact">Formulaire de contact en ligne</a></p>' => '<p dir="ltr">contact@ambassade-mauritanie.fr</p><p dir="ltr">+33 1 XX XX XX XX</p><p><a href="/ar/contact">استمارة الاتصال عبر الإنترنت</a></p>',
  "<p>[À VALIDER] Adresse postale de l'ambassade.</p><p>Horaires d'ouverture au public : [À VALIDER].</p><p>Téléphone : [À VALIDER]</p>" => "<p>$check العنوان البريدي للسفارة.</p><p>أوقات استقبال الجمهور: $check.</p><p>الهاتف: $check</p>",
  // Isolat Unicode gauche-à-droite : le format de texte retire <bdi>.
  '<p>Urgences consulaires : +33 1 XX XX XX XX</p>' => "<p>الطوارئ القنصلية: \u{2066}+33 1 XX XX XX XX\u{2069}</p>",
  '<ul><li><a href="/demarches">Visas</a></li><li><a href="/demarches">Passeports &amp; CNI</a></li><li><a href="/demarches">État civil</a></li><li><a href="/demarches">Procurations</a></li><li><a href="/demarches">Tarifs &amp; délais</a></li></ul>' => '<ul><li><a href="/ar/demarches">التأشيرات</a></li><li><a href="/ar/demarches">جوازات السفر وبطاقات التعريف</a></li><li><a href="/ar/demarches">الحالة المدنية</a></li><li><a href="/ar/demarches">الوكالات</a></li><li><a href="/ar/demarches">الرسوم والآجال</a></li></ul>',
  '<ul><li><a href="/node/37">Mot de l\'Ambassadeur</a></li><li><a href="#">[À VALIDER] Équipe &amp; services</a></li><li><a href="#">[À VALIDER] Coopération bilatérale</a></li><li><a href="/contact">Horaires &amp; accès</a></li></ul>' => "<ul><li><a href=\"/ar/node/37\">كلمة السفير</a></li><li><a href=\"#\">$check الفريق والأقسام</a></li><li><a href=\"#\">$check التعاون الثنائي</a></li><li><a href=\"/ar/contact\">أوقات العمل والوصول</a></li></ul>",
  '<ul><li><a href="/node/36">Présentation</a></li><li><a href="#">[À VALIDER] Culture &amp; tourisme</a></li><li><a href="#">[À VALIDER] Économie</a></li><li><a href="#">[À VALIDER] Diplomatie</a></li></ul>' => "<ul><li><a href=\"/ar/node/36\">تقديم</a></li><li><a href=\"#\">$check الثقافة والسياحة</a></li><li><a href=\"#\">$check الاقتصاد</a></li><li><a href=\"#\">$check الدبلوماسية</a></li></ul>",
  '<p>© 2026 Ambassade de la République Islamique de Mauritanie en France</p>' => "<p>© 2026 $embassy</p>",

  // Taxonomies.
  'Service des visas' => 'قسم التأشيرات',
  "Service de l'état civil" => 'قسم الحالة المدنية',
  'Service consulaire général' => 'القسم القنصلي العام',
  'Communiqué' => 'بيان',
  'Événement' => 'حدث',
  'Presse' => 'صحافة',

  // Démarches.
  'Renouvellement de passeport' => 'تجديد جواز السفر',
  '10 jours ouvrés' => '10 أيام عمل',
  "<p>Dépôt du dossier uniquement sur rendez-vous. Retrait en personne, sur présentation d'une pièce d'identité.</p>" => '<p>يودَع الملف بموعد مسبق فقط. ويكون الاستلام شخصيًا بعد الإدلاء بوثيقة هوية.</p>',
  'Ancien passeport' => 'جواز السفر القديم',
  'Justificatif de domicile de moins de 3 mois' => 'إثبات سكن لا يزيد تاريخه على 3 أشهر',
  "2 photos d'identité aux normes" => 'صورتان شمسيتان مطابقتان للمعايير',
  'Ressortissants mauritaniens majeurs résidant en France.' => 'المواطنون الموريتانيون البالغون المقيمون في فرنسا.',
  '<p>[À VALIDER] Tarif consulaire en vigueur.</p>' => "<p>$check الرسم القنصلي المعمول به.</p>",
  'Demande de visa touristique' => 'طلب تأشيرة سياحية',
  '5 jours ouvrés' => '5 أيام عمل',
  '<p>Dépôt sur rendez-vous ou par courrier avec enveloppe de retour affranchie.</p>' => '<p>يكون الإيداع بموعد مسبق أو بالبريد مع ظرف للإرجاع مدفوع الرسوم.</p>',
  'Passeport valide 6 mois après la date de retour' => 'جواز سفر صالح لمدة 6 أشهر بعد تاريخ العودة',
  'Formulaire de demande complété' => 'استمارة الطلب معبّأة',
  "2 photos d'identité" => 'صورتان شمسيتان',
  'Réservation de vol aller-retour' => 'حجز رحلة ذهاب وإياب',
  'Toute personne souhaitant se rendre en Mauritanie à titre touristique.' => 'كل من يرغب في زيارة موريتانيا بغرض السياحة.',
  '<p>[À VALIDER] Tarif selon la nationalité.</p>' => "<p>$check الرسم حسب الجنسية.</p>",
  "Établissement d'une carte nationale d'identité" => 'استخراج بطاقة التعريف الوطنية',
  '15 jours ouvrés' => '15 يوم عمل',
  '<p>Dépôt sur rendez-vous, retrait en personne.</p>' => '<p>يكون الإيداع بموعد مسبق، والاستلام شخصيًا.</p>',
  'Acte de naissance' => 'عقد الميلاد',
  'Justificatif de domicile' => 'إثبات السكن',
  'Ressortissants mauritaniens inscrits au registre consulaire.' => 'المواطنون الموريتانيون المسجّلون في السجل القنصلي.',
  '<p>[À VALIDER]</p>' => "<p>$check</p>",
  'Certificat de vie' => 'شهادة الحياة',
  'Délivrance immédiate sur rendez-vous' => 'تُسلَّم فورًا بموعد مسبق',
  '<p>Présentation obligatoire en personne au guichet consulaire.</p>' => '<p>الحضور الشخصي إلى الشباك القنصلي إلزامي.</p>',
  "Pièce d'identité" => 'وثيقة هوية',
  'Ressortissants mauritaniens résidant en France percevant une pension.' => 'المواطنون الموريتانيون المقيمون في فرنسا الذين يتقاضون معاشًا.',
  'Légalisation de documents' => 'تصديق الوثائق',
  '3 jours ouvrés' => '3 أيام عمل',
  '<p>Dépôt sur rendez-vous ou par courrier.</p>' => '<p>يكون الإيداع بموعد مسبق أو بالبريد.</p>',
  'Document original' => 'الوثيقة الأصلية',
  'Copie du document' => 'نسخة من الوثيقة',
  "Pièce d'identité du demandeur" => 'وثيقة هوية مقدّم الطلب',
  'Toute personne souhaitant faire authentifier un document destiné à la Mauritanie.' => 'كل من يرغب في تصديق وثيقة موجّهة إلى موريتانيا.',
  '<p>[À VALIDER] Tarif par document.</p>' => "<p>$check الرسم عن كل وثيقة.</p>",
  "Transcription d'acte de naissance" => 'تقييد عقد الميلاد',
  '20 jours ouvrés' => '20 يوم عمل',
  '<p>Dépôt sur rendez-vous, retrait en personne ou par courrier.</p>' => '<p>يكون الإيداع بموعد مسبق، والاستلام شخصيًا أو بالبريد.</p>',
  'Acte de naissance français (copie intégrale)' => 'عقد الميلاد الفرنسي (نسخة كاملة)',
  'Livret de famille ou acte de mariage des parents' => 'الدفتر العائلي أو عقد زواج الوالدين',
  "Pièces d'identité des parents" => 'وثائق هوية الوالدين',
  "Parents d'un enfant né en France souhaitant transcrire l'acte de naissance à l'état civil mauritanien." => 'والدا طفل مولود في فرنسا يرغبان في تقييد عقد ميلاده في الحالة المدنية الموريتانية.',

  // Actualités et alerte.
  'Ouverture exceptionnelle le samedi 14 février' => 'فتح استثنائي يوم السبت 14 فبراير',
  "L'ambassade ouvrira exceptionnellement ses portes le samedi 14 février pour l'accueil du public." => 'تفتح السفارة أبوابها بصفة استثنائية يوم السبت 14 فبراير لاستقبال الجمهور.',
  '<p>[À VALIDER] Détails pratiques : horaires, services concernés, modalités de prise de rendez-vous.</p>' => "<p>$check تفاصيل عملية: الأوقات والأقسام المعنية وطريقة حجز المواعيد.</p>",
  'Journée culturelle mauritanienne à Paris' => 'يوم ثقافي موريتاني في باريس',
  "L'ambassade organise une journée culturelle mettant à l'honneur l'artisanat et la gastronomie mauritanienne." => 'تنظّم السفارة يومًا ثقافيًا يحتفي بالصناعة التقليدية والمطبخ الموريتاني.',
  "<p>[À VALIDER] Programme, lieu, horaires et modalités d'inscription.</p>" => "<p>$check البرنامج والمكان والتوقيت وطريقة التسجيل.</p>",
  'Nouveaux horaires du service des visas' => 'مواعيد جديدة لقسم التأشيرات',
  "Le service des visas adapte ses horaires d'accueil à compter du mois prochain." => 'يعدّل قسم التأشيرات أوقات الاستقبال ابتداءً من الشهر المقبل.',
  '<p>[À VALIDER] Détail des nouveaux horaires par service.</p>' => "<p>$check تفاصيل المواعيد الجديدة لكل قسم.</p>",
  'Communiqué de presse : visite officielle' => 'بيان صحفي: زيارة رسمية',
  "L'ambassade annonce la tenue d'une visite officielle de délégation mauritanienne en France." => 'تعلن السفارة عن زيارة رسمية لوفد موريتاني إلى فرنسا.',
  '<p>[À VALIDER] Contenu du communiqué de presse.</p>' => "<p>$check نص البيان الصحفي.</p>",
  'Mise à jour de la procédure de demande de passeport' => 'تحديث إجراءات طلب جواز السفر',
  "La procédure de demande de renouvellement de passeport évolue à compter de ce mois-ci." => 'تتغيّر إجراءات طلب تجديد جواز السفر ابتداءً من هذا الشهر.',
  '<p>[À VALIDER] Détail des changements de procédure.</p>' => "<p>$check تفاصيل التغييرات في الإجراءات.</p>",
  'Fermeture exceptionnelle des services consulaires' => 'إغلاق استثنائي للمصالح القنصلية',
  "<p>L'Ambassade sera exceptionnellement fermée le 28 novembre (Fête de l'Indépendance).</p>" => '<p>ستغلق السفارة أبوابها بصفة استثنائية يوم 28 نوفمبر (عيد الاستقلال).</p>',

  // Pages et composants.
  "<p>[À VALIDER] Biographie et mot de l'Ambassadeur.</p>" => "<p>$check السيرة الذاتية وكلمة السفير.</p>",
  '<p>[À VALIDER] Contenu de la rubrique « La Mauritanie » à fournir par le service concerné.</p>' => "<p>$check محتوى قسم «موريتانيا» يقدّمه القسم المعني.</p>",
  '<p>[À VALIDER] Contenu de la rubrique « Espace étudiants » à fournir par le service concerné.</p>' => "<p>$check محتوى قسم «فضاء الطلاب» يقدّمه القسم المعني.</p>",
  'Quels documents fournir ?' => 'ما الوثائق المطلوبة؟',
  '<p>Passeport et justificatif de domicile.</p>' => '<p>جواز السفر وإثبات السكن.</p>',
  '<p>Texte de démonstration.</p>' => '<p>نص توضيحي.</p>',
  'Une question ?' => 'سؤال؟',
  '<p>Une réponse.</p>' => '<p>جواب.</p>',
  'Le passeport de mon enfant mineur suit-il la même procédure ?' => 'هل يخضع جواز سفر طفلي القاصر للإجراءات نفسها؟',
  "<p>Non, une procédure spécifique s'applique aux mineurs, avec autorisation des deux parents.</p>" => '<p>لا، يخضع القاصرون لإجراء خاص يتطلب إذن الوالدين معًا.</p>',
  "Le visa peut-il être obtenu à l'arrivée ?" => 'هل يمكن الحصول على التأشيرة عند الوصول؟',
  '<p>[À VALIDER] Se référer aux conditions en vigueur au moment du voyage.</p>' => "<p>$check يُرجع إلى الشروط المعمول بها وقت السفر.</p>",
  "<p>L'Ambassade de la République Islamique de Mauritanie en France représente les intérêts de la Mauritanie sur le territoire français. Elle assure les fonctions diplomatiques et consulaires au service de la communauté mauritanienne et des relations bilatérales entre les deux pays.</p><p>[À VALIDER] Compléter avec le mot de l'Ambassadeur et les missions détaillées.</p>" => "<p>تمثّل $embassy مصالح موريتانيا على التراب الفرنسي، وتضطلع بالمهام الدبلوماسية والقنصلية في خدمة الجالية الموريتانية والعلاقات الثنائية بين البلدين.</p><p>$check تُستكمل بكلمة السفير وتفاصيل المهام.</p>",
  'Missions diplomatiques' => 'المهام الدبلوماسية',
  "<p>[À VALIDER] Détail des missions diplomatiques de l'ambassade.</p>" => "<p>$check تفاصيل المهام الدبلوماسية للسفارة.</p>",
  'Missions consulaires' => 'المهام القنصلية',
  '<p>[À VALIDER] Détail des missions consulaires (état civil, visas, protection des ressortissants).</p>' => "<p>$check تفاصيل المهام القنصلية (الحالة المدنية والتأشيرات وحماية المواطنين).</p>",
  "<h2>Horaires et adresse</h2><p>[À VALIDER] Adresse postale de l'ambassade.</p><p>Horaires d'ouverture au public : [À VALIDER].</p><p>Téléphone : [À VALIDER]</p>" => "<h2>أوقات العمل والعنوان</h2><p>$check العنوان البريدي للسفارة.</p><p>أوقات استقبال الجمهور: $check.</p><p>الهاتف: $check</p>",
  "<h2>Accès</h2><p>[À VALIDER — intégration d'une carte à valider avec le service RGPD/cookies, cf. politique de confidentialité]</p>" => "<h2>الوصول إلينا</h2><p>$check إدراج خريطة بالتنسيق مع المكلّف بحماية البيانات، انظر سياسة الخصوصية.</p>",

  // Pages légales.
  "<h2>Éditeur du site</h2><p>[À VALIDER] Ambassade de la République Islamique de Mauritanie en France — adresse, forme, représentant légal.</p><h2>Directeur de publication</h2><p>[À VALIDER]</p><h2>Hébergement</h2><p>[À VALIDER] Nom, adresse et contact de l'hébergeur.</p><h2>Conception et développement</h2><p>[À VALIDER]</p><h2>Propriété intellectuelle</h2><p>[À VALIDER] Mentions relatives aux droits de reproduction du contenu du site.</p><h2>Contact</h2><p>[À VALIDER]</p>" => "<h2>ناشر الموقع</h2><p>$check $embassy — العنوان والشكل القانوني والممثل القانوني.</p><h2>مدير النشر</h2><p>$check</p><h2>الاستضافة</h2><p>$check اسم مزوّد الاستضافة وعنوانه وبيانات الاتصال به.</p><h2>التصميم والتطوير</h2><p>$check</p><h2>الملكية الفكرية</h2><p>$check الأحكام المتعلقة بحقوق إعادة نشر محتوى الموقع.</p><h2>الاتصال</h2><p>$check</p>",
  "<h2>Responsable de traitement</h2><p>[À VALIDER] Ambassade de la République Islamique de Mauritanie en France.</p><h2>Finalités du traitement</h2><p>[À VALIDER] Gestion des démarches consulaires, traitement des demandes de contact, mesure d'audience du site.</p><h2>Base légale</h2><p>[À VALIDER] Mission de service public / consentement selon les traitements.</p><h2>Données collectées</h2><p>[À VALIDER] Détail des données collectées par formulaire (contact, démarches).</p><h2>Durée de conservation</h2><p>[À VALIDER]</p><h2>Destinataires des données</h2><p>[À VALIDER]</p><h2>Droits des personnes</h2><p>Conformément au RGPD, vous disposez d'un droit d'accès, de rectification, d'effacement et d'opposition. [À VALIDER] Modalités d'exercice et contact du délégué à la protection des données (DPO).</p><h2>Cookies et traceurs</h2><p>Ce site utilise un outil de mesure d'audience (Matomo) configuré en mode exempté de consentement (sans cookie, IP anonymisée), conformément aux recommandations de la CNIL. Aucun autre traceur non essentiel n'est déposé sans votre consentement (voir le bandeau de gestion des cookies).</p><h2>Réclamation</h2><p>Vous pouvez introduire une réclamation auprès de la CNIL (www.cnil.fr). [À VALIDER] Autorité de contrôle compétente le cas échéant.</p>" => "<h2>المسؤول عن المعالجة</h2><p>$check $embassy.</p><h2>أغراض المعالجة</h2><p>$check إدارة الإجراءات القنصلية ومعالجة طلبات الاتصال وقياس زيارات الموقع.</p><h2>الأساس القانوني</h2><p>$check مهمة المرفق العام أو الموافقة بحسب نوع المعالجة.</p><h2>البيانات المجمّعة</h2><p>$check تفاصيل البيانات المجمّعة في كل استمارة (الاتصال والإجراءات).</p><h2>مدة الحفظ</h2><p>$check</p><h2>الجهات المتلقّية للبيانات</h2><p>$check</p><h2>حقوق الأشخاص</h2><p>وفقًا للائحة العامة لحماية البيانات، لكم حق الاطلاع على بياناتكم وتصحيحها ومحوها والاعتراض على معالجتها. $check طرق ممارسة هذه الحقوق وبيانات الاتصال بالمكلّف بحماية البيانات.</p><h2>ملفات تعريف الارتباط وأدوات التتبع</h2><p>يستخدم هذا الموقع أداة لقياس الزيارات (Matomo) مضبوطة بحيث تُعفى من اشتراط الموافقة (دون ملفات تعريف ارتباط ومع إخفاء عنوان IP)، وفقًا لتوصيات اللجنة الوطنية الفرنسية للمعلوماتية والحريات (CNIL). ولا توضع أي أداة تتبع أخرى غير ضرورية دون موافقتكم (انظر شريط إدارة ملفات تعريف الارتباط).</p><h2>الشكاوى</h2><p>يمكنكم تقديم شكوى إلى CNIL ‏(www.cnil.fr). $check سلطة الرقابة المختصة عند الاقتضاء.</p>",
  "<p>L'Ambassade de la République Islamique de Mauritanie en France s'engage à rendre son site internet accessible conformément à l'article 47 de la loi n° 2005-102 du 11 février 2005.</p><h2>État de conformité</h2><p>[À VALIDER] Résultat de l'audit RGAA 4.1 (taux de conformité, date de l'audit).</p><h2>Résultats des tests</h2><p>[À VALIDER]</p><h2>Contenus non accessibles</h2><p>[À VALIDER] Non-conformités identifiées et dérogations pour charge disproportionnée.</p><h2>Établissement de cette déclaration</h2><p>[À VALIDER] Date d'établissement, technologies utilisées pour la réalisation du site, outils d'évaluation.</p><h2>Retour d'information et contact</h2><p>[À VALIDER] Moyen de contacter le responsable du site pour signaler un défaut d'accessibilité.</p><h2>Voies de recours</h2><p>Si vous constatez un défaut d'accessibilité vous empêchant d'accéder à un contenu, vous pouvez le signaler au responsable du site. Si vous n'obtenez pas de réponse satisfaisante, vous pouvez adresser une réclamation au Défenseur des droits.</p>" => "<p>تلتزم $embassy بجعل موقعها الإلكتروني متاحًا للجميع وفقًا للمادة 47 من القانون الفرنسي رقم 2005-102 المؤرخ في 11 فبراير 2005.</p><h2>حالة المطابقة</h2><p>$check نتيجة تدقيق المرجع RGAA 4.1 (نسبة المطابقة وتاريخ التدقيق).</p><h2>نتائج الاختبارات</h2><p>$check</p><h2>المحتويات غير المتاحة</h2><p>$check أوجه عدم المطابقة والاستثناءات بسبب العبء غير المتناسب.</p><h2>إعداد هذا البيان</h2><p>$check تاريخ الإعداد والتقنيات المستخدمة في إنجاز الموقع وأدوات التقييم.</p><h2>الملاحظات والاتصال</h2><p>$check وسيلة الاتصال بالمسؤول عن الموقع للإبلاغ عن خلل في إمكانية الوصول.</p><h2>سبل التظلم</h2><p>إذا لاحظتم خللًا يمنعكم من الوصول إلى محتوى ما، فيمكنكم إبلاغ المسؤول عن الموقع به. وإذا لم تتلقوا ردًا مُرضيًا، فيمكنكم رفع شكوى إلى المدافع عن الحقوق في فرنسا.</p>",
  '<ul><li><a href="/">Accueil</a></li><li><a href="/demarches">Démarches consulaires</a></li><li><a href="/actualites">Actualités</a></li><li><a href="/recherche">Recherche</a></li><li><a href="/contact">Contact</a></li><li><a href="/mentions-legales">Mentions légales</a></li><li><a href="/politique-de-confidentialite">Politique de confidentialité</a></li><li><a href="/declaration-accessibilite">Déclaration d\'accessibilité</a></li></ul>' => '<ul><li><a href="/ar">الرئيسية</a></li><li><a href="/ar/demarches">الإجراءات القنصلية</a></li><li><a href="/ar/actualites">الأخبار</a></li><li><a href="/ar/recherche">البحث</a></li><li><a href="/ar/contact">اتصل بنا</a></li><li><a href="/ar/mentions-legales">الإشعارات القانونية</a></li><li><a href="/ar/politique-de-confidentialite">سياسة الخصوصية</a></li><li><a href="/ar/declaration-accessibilite">بيان إمكانية الوصول</a></li></ul>',

  // Vues, formulaire et bandeau cookies.
  'Recherche' => 'البحث',
  'Rechercher' => 'ابحث',
  'Rechercher un mot-clé (3 caractères minimum)' => 'ابحث بكلمة مفتاحية (3 أحرف على الأقل)',
  'Type' => 'النوع',
  'Service' => 'القسم',
  'Filtrer' => 'تصفية',
  'Réinitialiser' => 'إعادة ضبط',
  'Trier par' => 'ترتيب حسب',
  'Éléments par page' => 'العناصر في الصفحة',
  '- Tout -' => '- الكل -',
  'Suivant ›' => 'التالي ›',
  '‹ Précédent' => '‹ السابق',
  '« Première' => '« الأولى',
  'Dernière »' => 'الأخيرة »',
  "Aucune actualité n'a été publiée pour le moment." => 'لم تُنشر أي أخبار حتى الآن.',
  'Aucune démarche ne correspond à ce filtre.' => 'لا يوجد إجراء يطابق هذا الخيار.',
  'Aucun résultat ne correspond à votre recherche.' => 'لا توجد نتائج مطابقة لبحثكم.',
  "Actualités de l'Ambassade de Mauritanie en France" => 'أخبار سفارة موريتانيا في فرنسا',
  'Votre message a bien été envoyé. Nous vous répondrons dans les meilleurs délais.' => 'تم إرسال رسالتكم بنجاح. سنرد عليكم في أقرب الآجال.',
  "<h2>Gestion des cookies</h2><p>Ce site utilise des cookies techniques nécessaires à son fonctionnement ainsi que, avec votre consentement, des cookies de mesure d'audience. Vous pouvez accepter ou refuser ces derniers.</p>" => '<h2>إدارة ملفات تعريف الارتباط</h2><p>يستخدم هذا الموقع ملفات تعريف ارتباط تقنية ضرورية لعمله، كما يستخدم بموافقتكم ملفات لقياس الزيارات. ويمكنكم قبول هذه الأخيرة أو رفضها.</p>',
  'Accepter' => 'قبول',
  'Refuser' => 'رفض',
  'En savoir plus' => 'اعرف المزيد',
  'Masquer' => 'إخفاء',
  '<h2>Vos choix en matière de cookies</h2><p>Vous avez accepté le dépôt de cookies. Vous pouvez retirer votre consentement à tout moment.</p>' => '<h2>خياراتكم بشأن ملفات تعريف الارتباط</h2><p>لقد وافقتم على استخدام ملفات تعريف الارتباط. ويمكنكم سحب موافقتكم في أي وقت.</p>',
  'Gérer les cookies' => 'إدارة ملفات الارتباط',
  'Retirer mon consentement' => 'سحب موافقتي',
  'Enregistrer mes choix' => 'حفظ خياراتي',
  'Accepter tous les cookies' => 'قبول جميع ملفات تعريف الارتباط',

  // Balise meta "description" par défaut.
  "Site officiel de l'Ambassade de la République Islamique de Mauritanie en France : démarches consulaires, actualités et informations pratiques." => "الموقع الرسمي لـ «{$embassy}»: الإجراءات القنصلية والأخبار والمعلومات العملية.",
];

// Chaînes du thème passées à t() (la source est déjà en français).
$interface = [
  'Adresse' => 'العنوان',
  'Alertes' => 'تنبيهات',
  'Contact' => 'تواصل',
  'Délais' => 'الآجال',
  'Formulaires' => 'الاستمارات',
  "Horaires d'ouverture" => 'أوقات العمل',
  'Important' => 'مهم',
  'Information' => 'معلومة',
  'Urgent' => 'عاجل',
  'Lire la suite' => 'اقرأ المزيد',
  'Menu' => 'القائمة',
  'Modalités de dépôt et de retrait' => 'طرق الإيداع والاستلام',
  'Pièces à fournir' => 'الوثائق المطلوبة',
  'Prendre RDV' => 'حجز موعد',
  'Public concerné' => 'الفئة المعنية',
  'Questions fréquentes' => 'أسئلة شائعة',
  'Tarifs' => 'الرسوم',
  'Toutes les actualités' => 'جميع الأخبار',
  'Toutes les démarches' => 'جميع الإجراءات',
  'Voir la démarche' => 'عرض الإجراء',
  // Messages du cœur et des modules sans traduction arabe importée.
  '- Any -' => '- الكل -',
  'Page not found' => 'الصفحة غير موجودة',
  'The requested page could not be found.' => 'تعذّر العثور على الصفحة المطلوبة.',
  'Leave this field blank' => 'اترك هذا الحقل فارغًا',
  'You must have JavaScript enabled to use this form.' => 'يجب تفعيل جافاسكريبت لاستخدام هذه الاستمارة.',
  'Pagination' => 'ترقيم الصفحات',
  'Current page' => 'الصفحة الحالية',
  'Page' => 'صفحة',
  'Go to page @key' => 'الانتقال إلى الصفحة @key',
  'Go to first page' => 'الانتقال إلى الصفحة الأولى',
  'Go to previous page' => 'الانتقال إلى الصفحة السابقة',
  'Go to next page' => 'الانتقال إلى الصفحة التالية',
  'Go to last page' => 'الانتقال إلى الصفحة الأخيرة',
  'First page' => 'الصفحة الأولى',
  'Previous page' => 'الصفحة السابقة',
  'Next page' => 'الصفحة التالية',
  'Last page' => 'الصفحة الأخيرة',
  '« First' => '« الأولى',
  '‹ Previous' => '‹ السابق',
  'Next ›' => 'التالي ›',
  'Last »' => 'الأخيرة »',
];

// --- 1. Activer la traduction des cartes, blocs et liens de menu. -----------
$manager = \Drupal::service('content_translation.manager');
$bundle_info = \Drupal::service('entity_type.bundle.info');
foreach (['paragraph', 'block_content', 'menu_link_content'] as $type) {
  foreach (array_keys($bundle_info->getBundleInfo($type)) as $bundle) {
    if (!$manager->isEnabled($type, $bundle)) {
      $manager->setEnabled($type, $bundle, TRUE);
    }
  }
}
// Les références de paragraphes restent communes aux langues : ce sont les
// paragraphes eux-mêmes qui sont traduits (recommandation du module).
foreach (FieldConfig::loadMultiple() as $field) {
  if ($field->getType() === 'entity_reference_revisions' && $field->isTranslatable()) {
    $field->setTranslatable(FALSE)->save();
  }
}
drupal_flush_all_caches();

// --- 2. Contenus (les paragraphes avant les nœuds qui les référencent). ------
$missing = [];
$etm = \Drupal::entityTypeManager();
$types = ['taxonomy_term', 'paragraph', 'block_content', 'menu_link_content', 'node'];
$text_types = ['string', 'string_long', 'text', 'text_long', 'text_with_summary', 'link'];
// Les contenus repris de l'ancien site ne sont pas dans le dictionnaire : les
// traduire ici créerait des versions « arabes » en français.
$imported = \Drupal::state()->get('import_wordpress', []);
foreach ($types as $type) {
  $etm->getStorage($type)->resetCache();
  foreach ($etm->getStorage($type)->loadMultiple() as $entity) {
    if ($entity->language()->getId() !== 'fr' || $entity->hasTranslation('ar')
      || ($type === 'node' && in_array($entity->id(), $imported))) {
      continue;
    }
    $values = [];
    foreach ($entity->getTranslatableFields(FALSE) as $name => $field) {
      $field_type = $field->getFieldDefinition()->getType();
      // "info" et "description" ne sont vus que dans le back-office.
      if (!in_array($field_type, $text_types, TRUE) || $field->isEmpty()
        || in_array($name, ['info', 'description', 'revision_log', 'parent_id', 'parent_type', 'parent_field_name'], TRUE)
        || ($type === 'menu_link_content' && $name === 'link')) {
        continue;
      }
      $items = $field->getValue();
      foreach ($items as &$item) {
        $key = $field_type === 'link' ? 'title' : 'value';
        if (empty($item[$key])) {
          continue;
        }
        if (isset($ar[$item[$key]])) {
          $item[$key] = $ar[$item[$key]];
        }
        else {
          $missing[] = "$type {$entity->id()} $name : {$item[$key]}";
        }
      }
      unset($item);
      $values[$name] = $items;
    }
    $translation = $entity->addTranslation('ar', $entity->toArray());
    foreach ($values as $name => $items) {
      $translation->set($name, $items);
    }
    if ($type === 'node') {
      // Même adresse que la version française, sous /ar.
      $alias = \Drupal::service('path_alias.manager')->getAliasByPath('/node/' . $entity->id(), 'fr');
      if (!str_starts_with($alias, '/node/')) {
        $translation->set('path', ['alias' => $alias, 'pathauto' => 0]);
      }
      $translation->set('moderation_state', $entity->get('moderation_state')->value);
    }
    elseif (method_exists($entity, 'setNewRevision')) {
      $entity->setNewRevision(FALSE);
    }
    $entity->save();
  }
}

// --- 3. Configuration (site, blocs, vues, formulaire, cookies). --------------
$keys = [
  'name', 'slogan', 'label', 'views_label', 'title', 'content', 'description',
  'submit_button', 'reset_button_label', 'exposed_sorts_label', 'items_per_page_label',
  'items_per_page_options_all_label', 'next', 'previous', 'first', 'last', 'use_more_text',
  'confirmation_message', 'value', 'popup_agree_button_message', 'popup_more_info_button_message',
  'popup_find_more_button_message', 'popup_hide_button_message', 'disagree_button_label',
  'withdraw_tab_button_label', 'withdraw_action_button_label',
  'save_preferences_button_label', 'accept_all_categories_button_label',
];
$language_manager = \Drupal::languageManager();
assert($language_manager instanceof ConfigurableLanguageManagerInterface);
$names = array_merge(
  ['system.site', 'eu_cookie_compliance.settings', 'metatag.metatag_defaults.global', 'webform.webform.contact'],
  \Drupal::configFactory()->listAll('block.block.ambassade_'),
  ['views.view.actualites', 'views.view.demarches', 'views.view.recherche'],
);
foreach ($names as $name) {
  $override = $language_manager->getLanguageConfigOverride('ar', $name);
  $walk = function (array $data, string $prefix) use (&$walk, $override, $keys, $ar): void {
    foreach ($data as $key => $value) {
      if (is_array($value)) {
        $walk($value, "$prefix$key.");
      }
      elseif (in_array($key, $keys, TRUE) && is_string($value) && isset($ar[$value])) {
        $override->set($prefix . $key, $ar[$value]);
      }
    }
  };
  $walk(\Drupal::config($name)->getOriginal('', FALSE), '');
  // Un override vide reste en base mais pas dans config/sync.
  $override->get() ? $override->save() : $override->delete();
}
// Les libellés du formulaire sont stockés dans une chaîne YAML.
// Demande de rendez-vous (créée par scripts/setup-rendez-vous.php).
$language_manager->getLanguageConfigOverride('ar', 'webform.webform.rendez_vous')
  ->set('title', 'حجز موعد')
  ->set('elements', Yaml::encode([
    'presentation' => [
      '#markup' => "<p>أرسلوا طلبكم، وستؤكد السفارة الموعد بالبريد الإلكتروني أو بالهاتف. لا يعتبر الموعد محجوزا ما لم يتم تأكيده.</p><ul><li>جواز السفر وبطاقة التعريف: الاثنين والثلاثاء والخميس من 9:30 إلى 14:00.</li><li>التقييد: الأربعاء والخميس من 9:30 إلى 14:00.</li><li>وثائق الحالة المدنية: بدون موعد، الجمعة من 9:30 إلى 13:00.</li><li>التأشيرة: تطلب عبر الإنترنت على <a href=\"http://anrpts.gov.mr/fr\">anrpts.gov.mr</a> بدون موعد.</li></ul><p>القسم القنصلي: 89 rue du Cherche-Midi, 75006 Paris. الهاتف: \u{2066}+33 1 45 04 88 54\u{2069}.</p>",
    ],
    'motif' => [
      '#title' => 'سبب الموعد',
      '#options' => [
        'passeport' => 'جواز السفر',
        'cni' => 'بطاقة التعريف الوطنية',
        'enrolement' => 'التقييد في سجل السكان',
      ],
    ],
    'date_titres' => ['#title' => 'التاريخ المطلوب'],
    'date_enrolement' => ['#title' => 'التاريخ المطلوب'],
    'heure' => ['#title' => 'الساعة المطلوبة'],
    'nom' => ['#title' => 'الاسم الكامل'],
    'email' => ['#title' => 'البريد الإلكتروني'],
    'telephone' => ['#title' => 'الهاتف'],
    'consentement' => ['#title' => 'أوافق على استخدام هذه المعلومات لمعالجة طلب الموعد. تحذف بعد 120 يوما.'],
    'actions' => ['#submit__label' => 'إرسال الطلب'],
  ]))
  ->set('settings', [
    'confirmation_title' => 'تم إرسال الطلب',
    'confirmation_message' => 'تم إرسال طلبكم. لا يعتبر موعدا ما لم تؤكده السفارة.',
  ])
  ->save();
$language_manager->getLanguageConfigOverride('ar', 'webform.webform.contact')
  ->set('elements', Yaml::encode([
    'nom' => ['#title' => 'الاسم الكامل'],
    'email' => ['#title' => 'البريد الإلكتروني'],
    'sujet' => ['#title' => 'الموضوع'],
    'message' => ['#title' => 'الرسالة'],
    'actions' => ['#submit__label' => 'إرسال'],
  ]))
  ->save();

// La recherche ne doit renvoyer que les contenus de la langue affichée.
$view = $etm->getStorage('view')->load('recherche');
$displays = $view->get('display');
$displays['default']['display_options']['filters']['search_api_language'] = [
  'id' => 'search_api_language',
  'table' => 'search_api_index_' . str_replace('search_api_index_', '', $view->get('base_table')),
  'field' => 'search_api_language',
  'plugin_id' => 'search_api_language',
  'value' => ['***LANGUAGE_language_content***' => '***LANGUAGE_language_content***'],
];
$view->set('display', $displays)->save();

// --- 4. Chaînes du thème. ----------------------------------------------------
$locale = \Drupal::service('locale.storage');
foreach ($interface as $source => $translation) {
  $string = $locale->findString(['source' => $source, 'context' => ''])
    ?: $locale->createString(['source' => $source])->save();
  $locale->createTranslation([
    'lid' => $string->lid,
    'language' => 'ar',
    'translation' => $translation,
    'customized' => 1,
  ])->save();
}
_locale_refresh_translations(['ar']);
$index = $etm->getStorage('search_api_index')->load(str_replace('search_api_index_', '', $view->get('base_table')));
$index->reindex();
$index->indexItems();
drupal_flush_all_caches();

echo $missing ? "Non traduits :\n" . implode("\n", $missing) . "\n" : "Tous les textes sont traduits.\n";
