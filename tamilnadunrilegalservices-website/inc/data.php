<?php
/**
 * Site content: services, FAQs, reviews and form options.
 * Each service gets its page at /services/<slug> automatically (template: services/service.php).
 * No fee amounts anywhere on this site: the consultation is described as a process only.
 */

$SERVICES = [
  'property-verification' => [
    'title' => 'Property Verification & Title Check', 'icon' => 'doc-check', 'group' => 'Property',
    'short' => 'Check a property\'s title, approvals and dues before you buy, sell or lend, without travelling.',
    'intro' => 'Before you pay for land, a flat or family property in Tamil Nadu, we check the chain of title, the Encumbrance Certificate, patta and approvals, and tell you in writing whether it is safe.',
    'handle' => ['Chain of title review, usually for 30 years', 'Encumbrance Certificate, patta, chitta and revenue record checks', 'Building and layout approval checks', 'Searches for pending cases, mortgages and unpaid dues', 'A written legal opinion, explained to you on a video call'],
    'docs' => ['Copies of the title deed and parent documents', 'Encumbrance Certificate, or the property details so we can obtain it', 'Patta and property tax receipts', 'Approved plan, if the property is a building or layout plot'],
    'answer' => ['How do I check a property\'s title in Tamil Nadu from abroad?', 'An advocate examines the chain of title documents (usually for 30 years), the Encumbrance Certificate, patta and revenue records, approvals and tax receipts, and checks for pending cases, mortgages and gaps in ownership. You receive a written legal opinion saying whether the title is clear and what must be fixed before you pay or register, explained on a video call.'],
    'faqs' => [
      ['Can you obtain the EC and certified copies for me?', 'Yes. We obtain the Encumbrance Certificate and certified copies of deeds from the Sub-Registrar office, so you only need to share the property details.'],
      ['How long does verification take?', 'It depends on how complete the documents are and how quickly offices issue copies. We give you a timeline once we have seen the papers.'],
    ],
  ],
  'property-purchase-sale' => [
    'title' => 'Buying or Selling Property from Abroad', 'icon' => 'register', 'group' => 'Property',
    'short' => 'Sale agreements, sale deeds and registration in Tamil Nadu, completed through power of attorney.',
    'intro' => 'You can buy or sell property in Tamil Nadu without flying down. We draft the agreement and sale deed, coordinate with the other side and the Sub-Registrar office, and the person you authorise signs for you.',
    'handle' => ['Title check before you commit', 'Sale agreement and sale deed drafting', 'Stamp duty and registration fees worked out', 'Registration at the Sub-Registrar office through your power of attorney holder', 'Patta transfer and property tax name change after registration'],
    'docs' => ['Passport and visa or OCI card copy', 'PAN card', 'Power of attorney, if you will not be present', 'Property documents'],
    'answer' => ['Can an NRI buy or sell property in Tamil Nadu without coming to India?', 'Yes. NRIs and OCI card holders can buy residential and commercial property in India (agricultural land, plantations and farmhouses are restricted). You can act through a registered power of attorney given to someone you trust in Tamil Nadu, who attends the Sub-Registrar office for you. On a sale, tax rules such as TDS on the sale price apply, so plan the paperwork early.'],
    'faqs' => [
      ['Can I send the sale money abroad?', 'Sale proceeds can generally be repatriated within the limits allowed by the RBI once taxes are paid. Your chartered accountant prepares the tax forms; we coordinate the legal documents with them.'],
      ['Who signs the deed if I cannot travel?', 'The person you appoint through a power of attorney signs and appears at the Sub-Registrar office. We draft the power of attorney so it covers exactly this transaction.'],
    ],
  ],
  'power-of-attorney' => [
    'title' => 'Power of Attorney for NRIs', 'icon' => 'key', 'group' => 'Property',
    'short' => 'A power of attorney that does exactly what you need, signed abroad and made valid in Tamil Nadu.',
    'intro' => 'A power of attorney lets someone you trust act for you in Tamil Nadu. We draft it for the exact task, tell you how to sign and attest it in your country, and get it stamped and registered here.',
    'handle' => ['Specific or general power of attorney drafted for the exact purpose', 'Guidance on signing before the Indian embassy or consulate, or by apostille', 'Stamping (adjudication) in Tamil Nadu after it arrives', 'Registration when the power of attorney is used to sell or transfer property', 'Cancelling an old power of attorney, or checking how a relative has used one'],
    'docs' => ['Your passport copy', 'ID proof of the person you are appointing', 'Details of the property or matter the power of attorney is for', 'Photographs, if the embassy or registration office asks for them'],
    'answer' => ['How does an NRI give a power of attorney for Tamil Nadu?', 'Sign the power of attorney before an Indian embassy or consulate officer, or before a notary and then have it apostilled, in the country where you live. Send the original to India, where it must be stamped (adjudicated) within three months of arrival. If it will be used to sell or transfer property, it should also be registered at the Sub-Registrar office.'],
    'faqs' => [
      ['Should I give a general or a specific power of attorney?', 'A specific power of attorney for one task, such as selling one property or handling one case, is usually safer. We suggest the narrowest form that gets the job done.'],
      ['How do I cancel a power of attorney I gave earlier?', 'By a deed of revocation, registered where the original was registered, and a notice to the attorney holder and anyone dealing with them.'],
    ],
  ],
  'property-documents' => [
    'title' => 'Patta, EC & Property Documents', 'icon' => 'folder', 'group' => 'Property',
    'short' => 'Patta transfer, EC, certified copies, legal heir certificates and tax name changes, obtained for you.',
    'intro' => 'Getting documents from Tamil Nadu offices is hard from abroad. We apply, follow up at the taluk, Sub-Registrar and corporation offices, and send you scanned copies, with originals by courier.',
    'handle' => ['Patta and chitta transfer (name change)', 'Encumbrance Certificates and certified copies of deeds', 'Property tax and electricity connection name change', 'Legal heir and death certificates', 'Tracing lost or missing property documents'],
    'docs' => ['Your passport copy', 'Property details: survey number, door number, village or area', 'Copies of any documents you already have', 'An authorisation or power of attorney, if the office needs a representative'],
    'answer' => ['How can an NRI get a patta transfer or an EC in Tamil Nadu?', 'An Encumbrance Certificate and certified copies can be applied for online or at the Sub-Registrar office, and patta transfer is applied for through the revenue department after the deed is registered. Offices often want the owner or an authorised person to appear, so we act through an authorisation or power of attorney, follow up the application and send you the documents.'],
    'faqs' => [
      ['Do I need to be in India for this?', 'Usually not. Most applications can be made through us with your authorisation or power of attorney.'],
      ['Can you find documents that are lost?', 'Often, yes. Certified copies of registered deeds can be obtained from the Sub-Registrar office, and revenue records from the taluk office.'],
    ],
  ],
  'property-disputes' => [
    'title' => 'Encroachment, Fraud & Property Disputes', 'icon' => 'shield', 'group' => 'Property',
    'short' => 'Stop encroachment, illegal sale or forged deeds on your property, through notice, police complaint or court.',
    'intro' => 'Vacant land and empty houses owned by NRIs are a common target. We act quickly: legal notice, police complaint, and a civil suit with an injunction to stop construction or sale.',
    'handle' => ['Encroachment and boundary disputes', 'Cancellation of forged or fraudulent deeds', 'Injunctions to stop illegal construction or sale', 'Recovering possession from relatives or occupants', 'Criminal complaints for cheating and forgery'],
    'docs' => ['Title deeds, patta and Encumbrance Certificate', 'Photos or videos of the encroachment', 'Any notices or letters you have received', 'Your ID proof'],
    'answer' => ['What can an NRI do if someone encroaches on or sells their property in Tamil Nadu?', 'Collect your title deeds, patta, Encumbrance Certificate and tax receipts, and send a legal notice. If the problem continues, file a civil suit for declaration of title, recovery of possession or a permanent injunction, and ask the court for an interim injunction to stop construction or sale while the case runs. A forged or fraudulent deed can be challenged by a suit for cancellation, generally within three years of learning about it.'],
    'faqs' => [
      ['Can the case be filed without me coming to India?', 'Yes. The case can be filed and run through your power of attorney holder and our advocates. Where your own evidence is needed, courts may allow video conferencing or other arrangements.'],
      ['How quickly can construction be stopped?', 'When the matter is urgent, we ask the court for an interim injunction at the first hearing.'],
    ],
  ],
  'partition-inheritance' => [
    'title' => 'Inheritance, Legal Heirship & Partition', 'icon' => 'tree', 'group' => 'Family',
    'short' => 'Claim your share of family property, get legal heir and succession certificates, and settle partition.',
    'intro' => 'When a parent or relative passes away, NRIs often find it hardest to claim their share. We get the certificates, divide the property by agreement where possible, and go to court when we must.',
    'handle' => ['Legal heir certificates and succession certificates', 'Partition deeds and family settlement deeds', 'Partition suits when the family does not agree', 'Release deeds to give up or transfer your share', 'Transfer of property, bank deposits and shares to heirs'],
    'docs' => ['Death certificate', 'Details of all legal heirs (a family tree)', 'Property documents', 'ID proofs of the heirs'],
    'answer' => ['How do NRI legal heirs claim a deceased person\'s property in Tamil Nadu?', 'First obtain the death certificate and a legal heir certificate from the Tahsildar, which lists the heirs. The heirs can then divide the property by a registered partition deed or family settlement or, if they disagree, through a partition suit in civil court. A succession certificate from the court is needed to claim debts and securities such as bank deposits and shares.'],
    'faqs' => [
      ['Can I file a partition suit while living abroad?', 'Yes. A person living outside India can file a partition suit through a power of attorney holder, with our advocates attending the hearings.'],
      ['Do daughters have equal rights in family property?', 'Yes. Since the 2005 amendment to the Hindu Succession Act, daughters have the same rights as sons in ancestral (coparcenary) property.'],
    ],
  ],
  'tenant-rental' => [
    'title' => 'Tenant & Rental Problems', 'icon' => 'home', 'group' => 'Property',
    'short' => 'Rental agreements, unpaid rent, overstaying tenants and deposit disputes for NRI landlords.',
    'intro' => 'Renting out your home in Tamil Nadu while you are abroad should not end in a dispute. We draft and register the tenancy, and act quickly if rent stops or a tenant refuses to leave.',
    'handle' => ['Rental agreement drafting and registration', 'Legal notice for unpaid rent or misuse', 'Eviction proceedings before the Rent Court', 'Recovery of rent arrears and damages', 'Handover and inspection when the tenant leaves'],
    'docs' => ['The rental agreement', 'Rent receipts or bank statements', 'Property documents', 'Tenant details'],
    'answer' => ['How can an NRI landlord evict a tenant in Tamil Nadu?', 'Under the Tamil Nadu Regulation of Rights and Responsibilities of Landlords and Tenants Act, 2017, tenancy agreements should be in writing and registered with the Rent Authority. A landlord can apply to the Rent Court for eviction on grounds such as unpaid rent, misuse, subletting without consent or the landlord\'s own need, and can act through a power of attorney holder.'],
    'faqs' => [
      ['My tenant has stopped paying and does not respond. What first?', 'Send a legal notice. Many tenants pay or vacate after a proper notice; if not, we file for eviction and recovery of arrears.'],
      ['Should my rental agreement be registered?', 'Yes. A written, registered agreement makes it far easier to evict a tenant and recover dues later.'],
    ],
  ],
  'divorce-family' => [
    'title' => 'NRI Divorce, Custody & Marriage', 'icon' => 'family', 'group' => 'Family',
    'short' => 'Mutual and contested divorce, maintenance, child custody and NRI marriage registration in Tamil Nadu courts.',
    'intro' => 'We handle NRI divorce and family cases in Tamil Nadu family courts with as little travel as possible, using power of attorney and video conferencing where the court permits.',
    'handle' => ['Mutual consent divorce', 'Contested divorce, and defending a case filed against you', 'Maintenance and child custody', 'NRI marriage registration', 'Replies to legal notices from India'],
    'docs' => ['Marriage certificate, or invitation and photos', 'Passport and visa copies', 'Address proof', 'Any notices or court papers you have received'],
    'answer' => ['How does NRI divorce work in Tamil Nadu?', 'If both spouses agree, they file a joint petition for mutual consent divorce in the Family Court; after a waiting period of at least six months, which the court can waive in some cases, both confirm consent and the court grants the divorce. If one spouse does not agree, a contested petition is filed on legal grounds such as cruelty or desertion. NRI spouses can often be represented through a power of attorney and appear by video conference, where the court allows.'],
    'faqs' => [
      ['Do I have to come to India for a mutual consent divorce?', 'Not always. Courts in Tamil Nadu have allowed NRI spouses to appear by video conference and act through a power of attorney holder in many cases, but the court decides. We plan the case to keep travel to a minimum.'],
      ['My spouse has filed a case in Tamil Nadu. What should I do?', 'Do not ignore the notice or summons. Send us the papers; we can appear for you and file your reply within the time allowed.'],
    ],
  ],
  'wills-estate' => [
    'title' => 'Wills & Estate Planning', 'icon' => 'will', 'group' => 'Family',
    'short' => 'A valid will for your property in India, registered if you wish and ready for probate if needed.',
    'intro' => 'A clear will saves your family years of dispute. We draft wills for your property in Tamil Nadu that you can sign abroad or during a visit, and handle probate for your heirs.',
    'handle' => ['Wills covering your assets in India', 'Registration of the will', 'Probate and letters of administration', 'Gift and settlement deeds as alternatives to a will', 'Private and family trusts'],
    'docs' => ['A list of your assets in India', 'Your ID proof', 'Details of the people you want to benefit'],
    'answer' => ['What makes a will valid in India?', 'A will must be made by a person of sound mind who is at least 18, signed by them, and attested by two witnesses who see them sign. Registration is optional but makes the will much harder to challenge. For property in Chennai, probate from the court may be needed before the property can be transferred, so the will should be drafted with that in mind.'],
    'faqs' => [
      ['Can I sign my will abroad?', 'Yes. A will signed before two witnesses is valid wherever you sign it. If you want it registered in India, that is usually done during a visit.'],
      ['Is a will better than a gift or settlement deed?', 'It depends on whether you want the transfer to happen now or after your lifetime. We explain both at the consultation.'],
    ],
  ],
  'court-cases' => [
    'title' => 'Court Cases & Litigation', 'icon' => 'court', 'group' => 'Court',
    'short' => 'Civil suits, criminal complaints, cheque bounce, consumer cases and Madras High Court petitions, run while you are abroad.',
    'intro' => 'If you have a case in Tamil Nadu, or need to file one, we represent you from the first notice to the final order, and send you an update after every hearing.',
    'handle' => ['Civil suits and appeals', 'Criminal complaints and anticipatory bail', 'Cheque bounce and money recovery', 'Consumer complaints', 'Writ petitions in the Madras High Court'],
    'docs' => ['Notices, FIR or court papers', 'Agreements and correspondence', 'Your ID proof'],
    'answer' => ['Can I manage a court case in Tamil Nadu while living abroad?', 'Yes. Your advocate appears for you at hearings, and a power of attorney holder can sign papers and attend where needed. Your own presence is usually needed only for evidence, and courts can allow video conferencing in suitable cases. You receive an update after every hearing.'],
    'faqs' => [
      ['Can you take over a case another advocate is handling?', 'Yes. With your signed vakalat and the current advocate\'s no objection, or the court\'s permission, we take over the file and review it.'],
      ['How will I know what happened at each hearing?', 'We send a short update by WhatsApp or email after every hearing, with copies of important orders.'],
    ],
  ],
  'tax-banking' => [
    'title' => 'Tax, Banking & Money Matters', 'icon' => 'percent', 'group' => 'Court',
    'short' => 'Income tax notices, disputes with banks, loan matters and the legal paperwork for sending money abroad.',
    'intro' => 'We handle the legal side of your money in India: replying to tax notices, disputes with banks, and the documents needed to sell assets and send money abroad, together with your chartered accountant.',
    'handle' => ['Replies to income tax and GST notices', 'Disputes with banks and NBFCs', 'Loan documentation and recovery matters', 'Legal documents for repatriation, with your chartered accountant', 'Tax appeals'],
    'docs' => ['The notice or letter you received', 'Bank statements and loan papers', 'Tax returns for the years concerned'],
    'answer' => ['What should an NRI do on receiving an income tax notice in India?', 'Read the notice to see what it asks for and the reply deadline, and do not ignore it. Gather the returns, bank statements and documents it refers to, and file a reply with supporting documents on the income tax portal before the due date. If an order is passed against you, it can be challenged by an appeal within the time allowed.'],
    'faqs' => [
      ['Do you file tax returns?', 'Tax returns and repatriation forms are filed by a chartered accountant. We handle notices, disputes and the legal documentation, and work with your CA.'],
    ],
  ],
];

$SERVICE_GROUPS = ['Property' => 'Property in Tamil Nadu', 'Family' => 'Family & inheritance', 'Court' => 'Court cases & money'];

// General FAQs (home page)
$FAQS = [
  ['Do I need to come to India?', 'Usually not. Most matters are handled through a power of attorney given to someone you trust, with our advocates doing the work in Tamil Nadu. If your presence is ever needed, we tell you early and plan around your travel.'],
  ['How do consultations work across time zones?', 'Consultations are by video call (Zoom, Google Meet or WhatsApp) at a time that suits you. Our office is open Monday to Saturday, 9 am to 8 pm India time, and we can arrange early or late calls when needed.'],
  ['How do I send documents?', 'Send scans on WhatsApp or email to start. If originals are needed, for example for registration or court, we tell you exactly which ones and how to courier them.'],
  ['How will I get updates?', 'By WhatsApp or email after every important step or hearing, with copies of documents and orders, so you always know where your matter stands.'],
  ['How are fees decided?', 'After the consultation, once we understand your matter, you receive a clear quote for the work before anything starts.'],
  ['Do you handle matters outside Chennai?', 'Yes. Our office is in Chennai, opposite the Madras High Court, and we handle matters across Tamil Nadu.'],
  ['Is what I share confidential?', 'Yes. Everything you share with us is confidential, in keeping with the professional duties of advocates.'],
];

// Client reviews (from the NRI landing page and Google reviews of ABI Law Firm)
$REVIEWS = [
  ['Parthi Subramanian', 'USA · Property transfer', 'When our father passed and left us property in Tamil Nadu, we were in the USA. Their team clearly explained the process and guided us every step of the way. They were always professional and responsive, and I\'ve already recommended them to relatives and friends.'],
  ['Rama Natarajan', 'Canada · Google review', 'I am an NRI from Canada and had been looking for a legal service provider for NRIs. Ms Abirami was friendly and professional, communicated effectively on email and WhatsApp, and the process was quite smooth.'],
  ['Sangeetha S Mani', 'NRI client · Google review', 'As an NRI, finding a trustworthy and straightforward lawyer in India can be incredibly challenging, but Advocate Abirami is a rare find. She listens with great intent and provides a very clear roadmap of how the legal process will unfold.'],
  ['Meera A', 'NRI client · Google review', 'The document verification process was easy and trustworthy. As an NRI client, I appreciated how well they understood that I wasn\'t physically available and handled everything seamlessly.'],
];

// Enquiry form options (the service text is sent to the CRM as "service")
$FORM_SERVICES = [
  'Property Verification', 'Property Sale / Purchase', 'Power of Attorney', 'Property Documents',
  'Property Dispute / Encroachment', 'Legal Heir / Succession', 'Partition / Family Property',
  'Tenant / Rental Problem', 'Divorce / Family', 'Will / Estate', 'Court Case', 'Tax / Repatriation', 'Other',
];
$COUNTRIES = ['USA', 'United Kingdom', 'Canada', 'Australia', 'Singapore', 'Malaysia', 'UAE', 'Saudi Arabia',
  'Qatar', 'Kuwait', 'Oman', 'Bahrain', 'New Zealand', 'Germany', 'Other'];
