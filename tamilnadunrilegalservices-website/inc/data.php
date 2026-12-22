<?php
/**
 * Site content: services, FAQs, reviews and form options.
 * Each service gets its page at /services/<slug> automatically (template: services/service.php).
 * Fields: title, icon (SVG sprite id in inc/layout.php), group, short (card text), intro (page lead),
 * when (typical situations), handle (what we do), docs (documents to keep ready),
 * answer [question, answer] (quick answer box), faqs [[q, a], ...].
 * Optional step-by-step timeline per service: $SERVICE_STEPS below.
 * No fee amounts anywhere on this site: the consultation is described as a process only.
 */

$SERVICES = [
  /* ---------------- PROPERTY: BUY, SELL & REGISTER (group Property) and RECORDS & PROTECTION (group Care) ---------------- */
  'property-verification' => [
    'title' => 'Property Verification & Title Check', 'icon' => 'doc-check', 'group' => 'Property',
    'short' => 'Check a property\'s title, approvals and dues before you buy, sell or lend, without travelling.',
    'intro' => 'Before you pay for land, a flat or family property in Tamil Nadu, we check the chain of title, the Encumbrance Certificate, patta and approvals, and tell you in writing whether it is safe.',
    'when' => ['You are buying land, a plot or a flat in Tamil Nadu from abroad', 'A relative or broker is pushing you to pay an advance quickly', 'You want to lend against, or invest in, a property', 'You inherited a property and want to know its true legal status'],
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
    'when' => ['You want to sell a parent\'s house or your own flat while living abroad', 'You are buying property in Tamil Nadu and cannot attend registration', 'The buyer or seller wants to move faster than you can travel', 'You need the sale money sent abroad after the sale'],
    'handle' => ['Title check before you commit', 'Sale agreement and sale deed drafting', 'Stamp duty and registration fees worked out', 'Registration at the Sub-Registrar office through your power of attorney holder', 'Patta transfer and property tax name change after registration'],
    'docs' => ['Passport and visa or OCI card copy', 'PAN card', 'Power of attorney, if you will not be present', 'Property documents'],
    'answer' => ['Can an NRI buy or sell property in Tamil Nadu without coming to India?', 'Yes. NRIs and OCI card holders can buy residential and commercial property in India (agricultural land, plantations and farmhouses are restricted). You can act through a registered power of attorney given to someone you trust in Tamil Nadu, who attends the Sub-Registrar office for you. On a sale, tax rules such as TDS on the sale price apply, so plan the paperwork early.'],
    'faqs' => [
      ['Can I send the sale money abroad?', 'Sale proceeds can generally be repatriated within the limits allowed by the RBI once taxes are paid. Your chartered accountant prepares the tax forms; we coordinate the legal documents with them.'],
      ['Who signs the deed if I cannot travel?', 'The person you appoint through a power of attorney signs and appears at the Sub-Registrar office. We draft the power of attorney so it covers exactly this transaction.'],
    ],
  ],
  'property-registration' => [
    'title' => 'Property Registration in Tamil Nadu', 'icon' => 'stamp', 'group' => 'Property',
    'short' => 'Sale, gift, settlement, release and partition deeds drafted and registered at the Sub-Registrar office.',
    'intro' => 'A property deed in Tamil Nadu is valid only once it is registered at the Sub-Registrar office. We draft the deed, check the guideline value and stamp duty, book the slot on TNREGINET and attend registration with you or your power of attorney holder.',
    'when' => ['You are buying or selling and the deed must be registered', 'You are transferring property to a parent, child or sibling', 'A deed or agreement from years ago was never registered', 'A registered deed has a mistake in the name, survey number or boundaries'],
    'handle' => ['Drafting sale, gift, settlement, release, partition, mortgage and rectification deeds', 'Guideline value check, and stamp duty and registration charges worked out before you commit', 'Online document entry and slot (token) booking on the TNREGINET portal', 'Attending the Sub-Registrar office with the parties or your power of attorney holder, for photo and biometric capture', 'Collecting the registered deed, couriering it to you and applying for patta transfer'],
    'docs' => ['Parent documents (earlier title deeds) of the property', 'ID and address proof of the parties and two witnesses', 'PAN card of the parties', 'Registered power of attorney, if you will not attend', 'Latest property tax receipt and EB bill'],
    'answer' => ['How is property registered in Tamil Nadu if the owner lives abroad?', 'Deeds are registered under the Registration Act, 1908 at the Sub-Registrar office for the area where the property is located. Stamp duty and registration charges are paid on the guideline value or the transaction value, whichever is higher, and the deed is entered and a slot booked on the TNREGINET portal. The person signing, or their registered power of attorney holder, appears with two witnesses for photo and biometric capture. After registration, the patta should be transferred to the new owner.'],
    'faqs' => [
      ['Can the deed be registered without me in India?', 'Yes. A person you appoint through a power of attorney, signed abroad and stamped in Tamil Nadu, can sign and appear at the Sub-Registrar office for you. We draft the power of attorney so it clearly covers the registration.'],
      ['What is the guideline value?', 'It is the minimum value fixed by the Tamil Nadu Registration Department for each street or survey number. Stamp duty is calculated on it when the agreed price is lower. We check it on TNREGINET before the deed is drafted.'],
      ['When do I get the registered deed?', 'The deed is scanned and returned after registration, usually the same day or within a few days. We send you a scan at once and courier the original if you want it abroad.'],
    ],
  ],
  'gift-settlement-release' => [
    'title' => 'Gift, Settlement & Release Deeds', 'icon' => 'gift', 'group' => 'Property',
    'short' => 'Transfer property within the family, or give up your share, using the right deed for your situation.',
    'intro' => 'Moving property to a parent, child, sibling or spouse is usually done by a settlement, gift or release deed. The right choice decides the stamp duty, the tax position and how safe the transfer is from later challenge. We advise, draft and register it.',
    'when' => ['You want to transfer your property to a parent, child or sibling in India', 'You want to give up your share in family property in favour of a sibling', 'Your parents want to settle property on their children during their lifetime', 'A gift or settlement deed needs to be cancelled, or someone is challenging one'],
    'handle' => ['Advice on settlement deed, gift deed, release deed or will, for your family', 'Drafting the deed, including conditions such as a life interest for parents', 'Concessional stamp duty for transfers to close family, where the law allows it', 'Registration at the Sub-Registrar office, through your power of attorney if you are abroad', 'Patta, property tax and EB name change after registration'],
    'docs' => ['Title documents of the property', 'Proof of relationship (birth certificates, passports or Aadhaar)', 'ID proof of the person giving and the person receiving', 'Death and legal heir certificates, if the property was inherited'],
    'answer' => ['What is the difference between a settlement deed and a release deed in Tamil Nadu?', 'A settlement deed transfers property to a family member, often with conditions such as the parent keeping a life interest, and Tamil Nadu charges concessional stamp duty when it is in favour of close family. A release deed is used by a co-owner, such as one of the legal heirs, to give up their share in jointly held property in favour of the other co-owners. A gift deed transfers property without payment and must be accepted during the giver\'s lifetime. All three must be registered to be valid.'],
    'faqs' => [
      ['Can a registered settlement deed be cancelled?', 'Generally not by one side alone once it has taken effect. It can be challenged in court on grounds such as fraud or undue influence, and senior citizens can approach the Maintenance Tribunal if a transfer was made on the condition of being cared for and that care is not given.'],
      ['Is there tax on a property gift to a relative?', 'Gifts from relatives, as defined in the Income Tax Act, are generally not taxed in the hands of the person receiving them. Confirm the position with your chartered accountant; we coordinate with them.'],
    ],
  ],
  'power-of-attorney' => [
    'title' => 'Power of Attorney for NRIs', 'icon' => 'key', 'group' => 'Property',
    'short' => 'A power of attorney that does exactly what you need, signed abroad and made valid in Tamil Nadu.',
    'intro' => 'A power of attorney lets someone you trust act for you in Tamil Nadu. We draft it for the exact task, tell you how to sign and attest it in your country, and get it stamped and registered here.',
    'when' => ['Someone must sign a sale, registration or court paper for you', 'You need a relative to collect documents or deal with offices', 'You gave a power of attorney years ago and want to cancel it', 'You suspect a relative is misusing a power of attorney'],
    'handle' => ['Specific or general power of attorney drafted for the exact purpose', 'Guidance on signing before the Indian embassy or consulate, or by apostille', 'Stamping (adjudication) in Tamil Nadu after it arrives', 'Registration when the power of attorney is used to sell or transfer property', 'Cancelling an old power of attorney, or checking how a relative has used one'],
    'docs' => ['Your passport copy', 'ID proof of the person you are appointing', 'Details of the property or matter the power of attorney is for', 'Photographs, if the embassy or registration office asks for them'],
    'answer' => ['How does an NRI give a power of attorney for Tamil Nadu?', 'Sign the power of attorney before an Indian embassy or consulate officer, or before a notary and then have it apostilled, in the country where you live. Send the original to India, where it must be stamped (adjudicated) within three months of arrival. If it will be used to sell or transfer property, it should also be registered at the Sub-Registrar office.'],
    'faqs' => [
      ['Should I give a general or a specific power of attorney?', 'A specific power of attorney for one task, such as selling one property or handling one case, is usually safer. We suggest the narrowest form that gets the job done.'],
      ['How do I cancel a power of attorney I gave earlier?', 'By a deed of revocation, registered where the original was registered, and a notice to the attorney holder and anyone dealing with them.'],
    ],
  ],
  'home-loan-mortgage' => [
    'title' => 'Home Loans, Mortgages & Bank Documents', 'icon' => 'bank', 'group' => 'Property',
    'short' => 'Legal checks for NRI home loans, mortgage release, and getting your original documents back from the bank.',
    'intro' => 'Banks need a legal scrutiny report before they lend, and once a loan is closed the mortgage must be released properly. We act for you, not the bank, so your title stays clean before, during and after the loan.',
    'when' => ['You are taking an NRI home loan to buy property in Tamil Nadu', 'You closed a loan but the bank has not returned your original documents', 'The Encumbrance Certificate still shows a loan you have repaid', 'A bank has sent you a SARFAESI or loan recovery notice'],
    'handle' => ['Title check before you apply, so the bank\'s legal opinion has no surprises', 'Review of the loan agreement and sanction terms', 'Registration of the mortgage or memorandum of deposit of title deeds', 'Release of mortgage registered after closure, so the EC is clear', 'Replies to SARFAESI notices and cases before the Debts Recovery Tribunal'],
    'docs' => ['Loan sanction letter and loan agreement', 'Property title documents', 'Loan closure letter (no-dues certificate)', 'Any notice received from the bank'],
    'answer' => ['What should an NRI do after closing a home loan in Tamil Nadu?', 'Collect the loan closure letter and every original title document the bank holds, checking each against the list you deposited. If a mortgage or memorandum of deposit of title deeds was registered, have a release registered at the Sub-Registrar office so the Encumbrance Certificate no longer shows the loan. RBI rules require banks to return original documents within 30 days of full repayment.'],
    'faqs' => [
      ['Can NRIs get a home loan in India?', 'Yes. NRIs and OCI card holders can take home loans from Indian banks to buy residential property, usually repaid through NRE or NRO accounts.'],
      ['The bank has lost my original documents. What now?', 'Under RBI rules the bank must help you obtain certified copies and compensate you for the delay. We send a notice to the bank and obtain certified copies from the Sub-Registrar office.'],
    ],
  ],
  'property-documents' => [
    'title' => 'Patta, EC & Property Documents', 'icon' => 'folder', 'group' => 'Care',
    'short' => 'Patta transfer, EC, certified copies, legal heir certificates and tax name changes, obtained for you.',
    'intro' => 'Getting documents from Tamil Nadu offices is hard from abroad. We apply, follow up at the taluk, Sub-Registrar and corporation offices, and send you scanned copies, with originals by courier.',
    'when' => ['The patta is still in a late parent\'s name', 'You need an EC or certified copy for a sale, loan or visa', 'Property tax or the electricity connection is in someone else\'s name', 'Original documents are lost or with a relative'],
    'handle' => ['Patta and chitta transfer (name change)', 'Encumbrance Certificates and certified copies of deeds', 'Property tax and electricity connection name change', 'Legal heir and death certificates', 'Tracing lost or missing property documents'],
    'docs' => ['Your passport copy', 'Property details: survey number, door number, village or area', 'Copies of any documents you already have', 'An authorisation or power of attorney, if the office needs a representative'],
    'answer' => ['How can an NRI get a patta transfer or an EC in Tamil Nadu?', 'An Encumbrance Certificate and certified copies can be applied for online or at the Sub-Registrar office, and patta transfer is applied for through the revenue department after the deed is registered. Offices often want the owner or an authorised person to appear, so we act through an authorisation or power of attorney, follow up the application and send you the documents.'],
    'faqs' => [
      ['Do I need to be in India for this?', 'Usually not. Most applications can be made through us with your authorisation or power of attorney.'],
      ['Can you find documents that are lost?', 'Often, yes. Certified copies of registered deeds can be obtained from the Sub-Registrar office, and revenue records from the taluk office.'],
    ],
  ],
  'agricultural-land' => [
    'title' => 'Agricultural Land & Farm Property', 'icon' => 'field', 'group' => 'Care',
    'short' => 'Inherit, protect, lease or sell agricultural land in Tamil Nadu as an NRI, within FEMA rules.',
    'intro' => 'NRIs and OCI card holders cannot buy agricultural land, but they can inherit it, keep it and sell it to a resident Indian. We clear the revenue records, fix boundaries, deal with tenants and occupants, and handle the lease or sale.',
    'when' => ['You have inherited farmland, a coconut grove or a plantation', 'The patta, chitta or adangal still shows an earlier owner', 'A neighbour or tenant farmer is claiming part of the land', 'You want to lease the land out or sell it'],
    'handle' => ['FEMA rules explained for your exact situation', 'Patta, chitta, adangal and FMB sketch checks and corrections', 'Land survey and boundary fixing through the revenue department', 'Written lease agreements for cultivation', 'Sale to a resident Indian buyer, and land-use conversion where the planning authority allows it'],
    'docs' => ['Title deeds and patta', 'Survey number, village and taluk', 'Death and legal heir certificates, if inherited', 'Your passport and OCI card copy'],
    'answer' => ['Can an NRI own agricultural land in Tamil Nadu?', 'Under FEMA rules, NRIs and OCI card holders cannot buy agricultural land, plantation property or farmhouses in India. They can inherit such land from a person resident in India, keep it, and sell it to a person resident in India. After inheriting, transfer the patta and other revenue records to your name and keep the land surveyed and protected, as unattended farmland is a common target of encroachment.'],
    'faqs' => [
      ['Can my agricultural land be converted to residential use?', 'Sometimes. Conversion needs approval from the planning authority (DTCP or CMDA) and depends on the location and land classification. We check whether it is possible before you plan a sale.'],
      ['Can I lease my farmland while I am abroad?', 'Yes. Use a written lease with a fixed term and clear terms on rent and handover, so the tenant cannot later claim rights over the land.'],
    ],
  ],
  'property-protection' => [
    'title' => 'Property Protection for NRIs', 'icon' => 'eye', 'group' => 'Care',
    'short' => 'Keep your vacant house or land safe: regular checks, records in your name and quick action if anyone interferes.',
    'intro' => 'A locked house or an empty plot is the property most at risk. We keep its legal records in order, check it regularly and watch the Encumbrance Certificate, so you hear about a problem before it becomes a court case.',
    'when' => ['Your land or house is vacant and no relative checks on it', 'Property tax, EB or water dues have fallen into arrears', 'You want proof that the property is still yours and untouched', 'You plan to sell or rent later and want the records ready'],
    'handle' => ['Site visits with dated photos and a short written report', 'Regular EC checks to catch a fraudulent sale or mortgage early', 'Patta, property tax and EB records kept in your name and paid up', 'Fencing, boundary stones and an owner\'s name board arranged', 'Immediate legal notice and police complaint if anyone encroaches'],
    'docs' => ['Title documents and patta', 'Latest tax and EB receipts', 'Location of the property (a map pin is enough)', 'An authorisation letter for site visits'],
    'answer' => ['How can an NRI protect vacant property in Tamil Nadu?', 'Keep the patta, property tax and electricity records in your own name, mark the boundary with a fence or stones and a board giving the owner\'s name, and have the site and the Encumbrance Certificate checked regularly so any fraudulent sale or mortgage shows up early. If someone encroaches, act at once with a legal notice, a police complaint and, if needed, a suit for injunction.'],
    'faqs' => [
      ['How often is the property checked?', 'As often as you choose: monthly, quarterly or before you travel. Each visit comes with dated photos and a short report on WhatsApp or email.'],
      ['Can I check the EC myself?', 'Yes, Encumbrance Certificates can be viewed on the TNREGINET portal. We read the entries for you and explain anything unusual.'],
    ],
  ],
  'property-disputes' => [
    'title' => 'Encroachment, Fraud & Property Disputes', 'icon' => 'shield', 'group' => 'Care',
    'short' => 'Stop encroachment, illegal sale or forged deeds on your property, through notice, police complaint or court.',
    'intro' => 'Vacant land and empty houses owned by NRIs are a common target. We act quickly: legal notice, police complaint, and a civil suit with an injunction to stop construction or sale.',
    'when' => ['Someone has built on or fenced part of your land', 'Your property was sold or mortgaged using a forged deed or power of attorney', 'A relative or occupant refuses to leave your house', 'A neighbour disputes your boundary'],
    'handle' => ['Encroachment and boundary disputes', 'Cancellation of forged or fraudulent deeds', 'Injunctions to stop illegal construction or sale', 'Recovering possession from relatives or occupants', 'Criminal complaints for cheating and forgery'],
    'docs' => ['Title deeds, patta and Encumbrance Certificate', 'Photos or videos of the encroachment', 'Any notices or letters you have received', 'Your ID proof'],
    'answer' => ['What can an NRI do if someone encroaches on or sells their property in Tamil Nadu?', 'Collect your title deeds, patta, Encumbrance Certificate and tax receipts, and send a legal notice. If the problem continues, file a civil suit for declaration of title, recovery of possession or a permanent injunction, and ask the court for an interim injunction to stop construction or sale while the case runs. A forged or fraudulent deed can be challenged by a suit for cancellation, generally within three years of learning about it.'],
    'faqs' => [
      ['Can the case be filed without me coming to India?', 'Yes. The case can be filed and run through your power of attorney holder and our advocates. Where your own evidence is needed, courts may allow video conferencing or other arrangements.'],
      ['How quickly can construction be stopped?', 'When the matter is urgent, we ask the court for an interim injunction at the first hearing.'],
    ],
  ],
  'tenant-rental' => [
    'title' => 'Tenant & Rental Problems', 'icon' => 'home', 'group' => 'Care',
    'short' => 'Rental agreements, unpaid rent, overstaying tenants and deposit disputes for NRI landlords.',
    'intro' => 'Renting out your home in Tamil Nadu while you are abroad should not end in a dispute. We draft and register the tenancy, and act quickly if rent stops or a tenant refuses to leave.',
    'when' => ['You are renting out your home for the first time while abroad', 'The tenant has stopped paying rent or stopped responding', 'The tenant refuses to leave at the end of the lease', 'The property has been damaged or sublet without permission'],
    'handle' => ['Rental agreement drafting and registration', 'Legal notice for unpaid rent or misuse', 'Eviction proceedings before the Rent Court', 'Recovery of rent arrears and damages', 'Handover and inspection when the tenant leaves'],
    'docs' => ['The rental agreement', 'Rent receipts or bank statements', 'Property documents', 'Tenant details'],
    'answer' => ['How can an NRI landlord evict a tenant in Tamil Nadu?', 'Under the Tamil Nadu Regulation of Rights and Responsibilities of Landlords and Tenants Act, 2017, tenancy agreements should be in writing and registered with the Rent Authority. A landlord can apply to the Rent Court for eviction on grounds such as unpaid rent, misuse, subletting without consent or the landlord\'s own need, and can act through a power of attorney holder.'],
    'faqs' => [
      ['My tenant has stopped paying and does not respond. What first?', 'Send a legal notice. Many tenants pay or vacate after a proper notice; if not, we file for eviction and recovery of arrears.'],
      ['Should my rental agreement be registered?', 'Yes. A written, registered agreement makes it far easier to evict a tenant and recover dues later.'],
    ],
  ],
  'land-development' => [
    'title' => 'Land Development & Builder Disputes', 'icon' => 'build', 'group' => 'Care',
    'short' => 'Joint development agreements, builder delays and approvals for land you own in Tamil Nadu.',
    'intro' => 'Giving your land to a builder, or buying a flat in a project, needs careful paperwork. We review and draft joint development agreements, check approvals, and act when a builder delays or defaults.',
    'when' => ['A builder has offered to develop your land for a share of flats', 'Your flat or villa project is delayed or not as promised', 'The builder has not handed over your share or the documents', 'You need layout, building or land-use approvals checked'],
    'handle' => ['Drafting and review of joint development agreements', 'Checking the builder\'s approvals and project registration', 'Registration of the agreement and the builder\'s power of attorney', 'Notices and claims for delay, defects or non-delivery', 'Complaints before RERA, consumer forums or civil courts'],
    'docs' => ['Title documents of the land', 'The builder\'s proposal or draft agreement', 'Approvals, brochure and payment receipts (for flat buyers)', 'Correspondence with the builder'],
    'answer' => ['What should an NRI check before signing a joint development agreement?', 'A joint development agreement lets a builder develop your land in return for a share of the built-up area or the sale proceeds. Before signing, check the builder\'s track record, approvals and RERA registration, and make sure the agreement and the power of attorney given to the builder are registered, with clear timelines, your exact share and penalties for delay. If the builder defaults, you can act under the agreement, before RERA or in court.'],
    'faqs' => [
      ['My builder is years late. What can I do?', 'Depending on the project and your agreement, you can claim delay compensation or a refund before RERA or a consumer commission, or enforce the agreement in court. We review your papers and suggest the fastest route.'],
      ['Should the builder get a power of attorney for my land?', 'Often yes, but it must be limited to the project, registered, and tied to the agreement so it cannot be misused.'],
    ],
  ],

  /* ---------------- FAMILY ---------------- */
  'partition-inheritance' => [
    'title' => 'Inheritance, Legal Heirship & Partition', 'icon' => 'tree', 'group' => 'Family',
    'short' => 'Claim your share of family property, get legal heir and succession certificates, and settle partition.',
    'intro' => 'When a parent or relative passes away, NRIs often find it hardest to claim their share. We get the certificates, divide the property by agreement where possible, and go to court when we must.',
    'when' => ['A parent has passed away and the property is still in their name', 'Siblings or relatives in India are not sharing family property', 'You want to give up or transfer your share to a family member', 'Bank deposits or shares of a deceased relative need to be claimed'],
    'handle' => ['Legal heir certificates and succession certificates', 'Partition deeds and family settlement deeds', 'Partition suits when the family does not agree', 'Release deeds to give up or transfer your share', 'Transfer of property, bank deposits and shares to heirs'],
    'docs' => ['Death certificate', 'Details of all legal heirs (a family tree)', 'Property documents', 'ID proofs of the heirs'],
    'answer' => ['How do NRI legal heirs claim a deceased person\'s property in Tamil Nadu?', 'First obtain the death certificate and a legal heir certificate from the Tahsildar, which lists the heirs. The heirs can then divide the property by a registered partition deed or family settlement or, if they disagree, through a partition suit in civil court. A succession certificate from the court is needed to claim debts and securities such as bank deposits and shares.'],
    'faqs' => [
      ['Can I file a partition suit while living abroad?', 'Yes. A person living outside India can file a partition suit through a power of attorney holder, with our advocates attending the hearings.'],
      ['Do daughters have equal rights in family property?', 'Yes. Since the 2005 amendment to the Hindu Succession Act, daughters have the same rights as sons in ancestral (coparcenary) property.'],
    ],
  ],
  'divorce-family' => [
    'title' => 'NRI Divorce, Custody & Maintenance', 'icon' => 'family', 'group' => 'Family',
    'short' => 'Mutual and contested divorce, maintenance and child custody in Tamil Nadu family courts.',
    'intro' => 'We handle NRI divorce and family cases in Tamil Nadu family courts with as little travel as possible, using power of attorney and video conferencing where the court permits.',
    'when' => ['You and your spouse have agreed to separate', 'Your spouse has filed a case or sent a notice in Tamil Nadu', 'You need maintenance or custody arrangements settled', 'A foreign divorce needs to be recognised or contested in India'],
    'handle' => ['Mutual consent divorce', 'Contested divorce, and defending a case filed against you', 'Maintenance and child custody', 'Domestic violence and protection matters', 'Replies to legal notices from India'],
    'docs' => ['Marriage certificate, or invitation and photos', 'Passport and visa copies', 'Address proof', 'Any notices or court papers you have received'],
    'answer' => ['How does NRI divorce work in Tamil Nadu?', 'If both spouses agree, they file a joint petition for mutual consent divorce in the Family Court; after a waiting period of at least six months, which the court can waive in some cases, both confirm consent and the court grants the divorce. If one spouse does not agree, a contested petition is filed on legal grounds such as cruelty or desertion. NRI spouses can often be represented through a power of attorney and appear by video conference, where the court allows.'],
    'faqs' => [
      ['Do I have to come to India for a mutual consent divorce?', 'Not always. Courts in Tamil Nadu have allowed NRI spouses to appear by video conference and act through a power of attorney holder in many cases, but the court decides. We plan the case to keep travel to a minimum.'],
      ['My spouse has filed a case in Tamil Nadu. What should I do?', 'Do not ignore the notice or summons. Send us the papers; we can appear for you and file your reply within the time allowed.'],
    ],
  ],
  'adoption' => [
    'title' => 'Adoption for NRIs & OCI Families', 'icon' => 'heart', 'group' => 'Family',
    'short' => 'Legal guidance for adopting a child from India, including a relative\'s child, and the papers for immigration.',
    'intro' => 'Adoption by NRI and OCI families follows strict procedures. We explain which law applies to you, prepare the documents and represent you before the authorities, so the adoption is valid in India and accepted abroad.',
    'when' => ['You want to adopt a child from India through the official process', 'You want to adopt a relative\'s child', 'Your earlier adoption deed is not accepted for a passport or visa', 'You need an adoption order for immigration'],
    'handle' => ['Advice on the right route: CARA process or adoption deed', 'Adoption deeds and their registration, where the law allows', 'Applications and representation for adoption orders', 'Documents for passport and immigration of the child', 'Coordination with your home-study agency abroad'],
    'docs' => ['Passports and visa or OCI copies of the adoptive parents', 'Marriage certificate', 'Home study report from your country (for the CARA process)', 'Details of the child and birth parents (for a relative adoption)'],
    'answer' => ['How can NRIs adopt a child from India?', 'NRIs and OCI card holders can adopt through the Central Adoption Resource Authority (CARA) under the Juvenile Justice Act and the Adoption Regulations, 2022, which include a home study in your country and an adoption order from the District Magistrate. Hindu families adopting a relative\'s child may also use the Hindu Adoptions and Maintenance Act, 1956, by a registered adoption deed, but an order may still be needed for a passport and immigration.'],
    'faqs' => [
      ['Is an adoption deed enough for a visa?', 'Often not. Many countries ask for an adoption order, so we advise on the route that your destination country will accept.'],
      ['How long does adoption take?', 'It depends on the route and on the authorities. We explain the expected stages and timeline at the consultation.'],
    ],
  ],
  'wills-estate' => [
    'title' => 'Wills, Trusts & Estate Planning', 'icon' => 'will', 'group' => 'Family',
    'short' => 'A valid will for your property in India, registered if you wish and ready for probate if needed.',
    'intro' => 'A clear will saves your family years of dispute. We draft wills for your property in Tamil Nadu that you can sign abroad or during a visit, set up family trusts, and handle probate for your heirs.',
    'when' => ['You own property or savings in India and have no will', 'Your children live abroad and will inherit Indian assets', 'You want to divide property among children without later disputes', 'A will needs probate before property can be transferred'],
    'handle' => ['Wills covering your assets in India', 'Registration of the will', 'Probate and letters of administration', 'Gift and settlement deeds as alternatives to a will', 'Private and family trusts'],
    'docs' => ['A list of your assets in India', 'Your ID proof', 'Details of the people you want to benefit'],
    'answer' => ['What makes a will valid in India?', 'A will must be made by a person of sound mind who is at least 18, signed by them, and attested by two witnesses who see them sign. Registration is optional but makes the will much harder to challenge. For property in Chennai, probate from the court may be needed before the property can be transferred, so the will should be drafted with that in mind.'],
    'faqs' => [
      ['Can I sign my will abroad?', 'Yes. A will signed before two witnesses is valid wherever you sign it. If you want it registered in India, that is usually done during a visit.'],
      ['Is a will better than a gift or settlement deed?', 'It depends on whether you want the transfer to happen now or after your lifetime. We explain both at the consultation.'],
    ],
  ],

  /* ---------------- COURT, MONEY & BUSINESS ---------------- */
  'court-cases' => [
    'title' => 'Civil Cases & Madras High Court', 'icon' => 'court', 'group' => 'Court',
    'short' => 'Civil suits, money recovery, cheque bounce and Madras High Court petitions, run while you are abroad.',
    'intro' => 'If you have a case in Tamil Nadu, or need to file one, we represent you from the first notice to the final order, and send you an update after every hearing.',
    'when' => ['You need to file a case in Tamil Nadu but cannot attend court', 'A case has been filed against you and you have received summons', 'Your current advocate is not updating you', 'A government office has wrongly refused or delayed your application'],
    'handle' => ['Civil suits, injunctions and appeals', 'Cheque bounce and money recovery cases', 'Execution of decrees and orders', 'Writ petitions in the Madras High Court', 'Taking over and reviewing an existing case'],
    'docs' => ['Notices or court papers', 'Agreements and correspondence', 'Your ID proof'],
    'answer' => ['Can I manage a court case in Tamil Nadu while living abroad?', 'Yes. Your advocate appears for you at hearings, and a power of attorney holder can sign papers and attend where needed. Your own presence is usually needed only for evidence, and courts can allow video conferencing in suitable cases. You receive an update after every hearing.'],
    'faqs' => [
      ['Can you take over a case another advocate is handling?', 'Yes. With your signed vakalat and the current advocate\'s no objection, or the court\'s permission, we take over the file and review it.'],
      ['How will I know what happened at each hearing?', 'We send a short update by WhatsApp or email after every hearing, with copies of important orders.'],
    ],
  ],
  'criminal-cases-bail' => [
    'title' => 'Criminal Cases & Anticipatory Bail', 'icon' => 'alert', 'group' => 'Court',
    'short' => 'Anticipatory bail, false complaints, cheating and forgery cases, and complaints you need to file.',
    'intro' => 'A complaint filed in India while you live abroad can affect your travel and job. We act quickly: get the complaint papers, apply for anticipatory bail where needed, and defend or quash false cases.',
    'when' => ['A complaint or FIR has been filed against you in Tamil Nadu', 'You fear arrest when you next travel to India', 'You were cheated over property or money and want to file a complaint', 'A family dispute has turned into a criminal case'],
    'handle' => ['Anticipatory bail before the Sessions Court or the High Court', 'Petitions to quash false or abusive cases', 'Defence in criminal trials', 'Police complaints for cheating, forgery and breach of trust', 'Look-out circular and passport-related concerns'],
    'docs' => ['A copy of the FIR, complaint or summons', 'Any notices from the police', 'Documents that support your side', 'Your passport and visa copies'],
    'answer' => ['What should an NRI do if a criminal complaint is filed in Tamil Nadu?', 'Get a copy of the FIR or complaint, do not ignore police summons, and speak to a lawyer before giving any statement. If you fear arrest, you can apply for anticipatory bail before the Sessions Court or the High Court. If the case is false or an abuse of process, a petition to quash it can be filed in the Madras High Court.'],
    'faqs' => [
      ['Can I get anticipatory bail while I am abroad?', 'An application can be filed through your advocate, and courts consider it on its facts. We advise on timing before you travel.'],
      ['Will a case affect my travel?', 'It can, especially if a look-out circular is issued. Acting early gives you the most options.'],
    ],
  ],
  'consumer-complaints' => [
    'title' => 'Consumer Complaints', 'icon' => 'bag', 'group' => 'Court',
    'short' => 'Complaints against builders, banks, insurers, hospitals and sellers for refunds and compensation.',
    'intro' => 'Consumer commissions give a faster, simpler route than civil courts. We send the legal notice, file your complaint, and represent you so you do not have to attend each hearing.',
    'when' => ['A builder has delayed your flat or not delivered what was promised', 'An insurer has rejected a genuine claim', 'A bank or service provider charged you wrongly', 'A product or service you paid for was defective'],
    'handle' => ['Legal notice to the seller or service provider', 'Complaints before the District, State or National Commission', 'Online filing through e-Daakhil', 'Claims for refund, replacement and compensation', 'Appeals and execution of orders'],
    'docs' => ['Invoices, receipts or the agreement', 'Correspondence and complaints already made', 'Photos or reports of the defect', 'Your ID proof'],
    'answer' => ['How do I file a consumer complaint in Tamil Nadu?', 'First send a written complaint or legal notice to the seller or service provider. If the problem is not resolved, file a complaint before the District, State or National Consumer Commission, depending on the value of what you paid, generally within two years. Complaints can also be filed online on the e-Daakhil portal, asking for a refund, replacement or compensation.'],
    'faqs' => [
      ['Can I file a consumer complaint from abroad?', 'Yes. Complaints can be filed online and we appear for you at hearings.'],
      ['What can I claim?', 'Depending on the case, a refund, replacement or repair, compensation for loss and mental agony, and litigation costs.'],
    ],
  ],
  'arbitration-mediation' => [
    'title' => 'Arbitration, Mediation & Business Disputes', 'icon' => 'handshake', 'group' => 'Corporate',
    'short' => 'Resolve disputes with partners, builders and businesses through mediation, arbitration or court.',
    'intro' => 'Many disputes settle faster outside court. We negotiate and mediate where possible, and represent you in arbitration or court when the other side will not cooperate.',
    'when' => ['A business partner or company owes you money', 'Your contract has an arbitration clause and a dispute has arisen', 'You want to settle a family or business dispute without a long case', 'You need an arbitration award enforced in India'],
    'handle' => ['Negotiation and mediation', 'Arbitration under your contract', 'Court petitions for interim protection during arbitration', 'Challenging or enforcing arbitration awards', 'Commercial suits when arbitration does not apply'],
    'docs' => ['The contract or agreement', 'Invoices, payments and correspondence', 'Any notices exchanged'],
    'answer' => ['How does arbitration work in India?', 'If a contract has an arbitration clause, the dispute goes to an arbitrator instead of a civil court. The parties appoint the arbitrator (or the High Court does, if they cannot agree), each side files its claims and evidence, and the arbitrator gives a binding award. The award can be challenged only on limited grounds under Section 34 of the Arbitration and Conciliation Act, 1996, and is enforced like a court decree.'],
    'faqs' => [
      ['Can arbitration hearings be held online?', 'Yes, often. Arbitration is flexible, and hearings can be held by video when the parties and the arbitrator agree.'],
      ['Is mediation binding?', 'A settlement reached in mediation becomes binding once it is signed, and court-annexed mediation settlements can be recorded by the court.'],
    ],
  ],
  'tax-banking' => [
    'title' => 'Tax, Banking & Money Matters', 'icon' => 'percent', 'group' => 'Corporate',
    'short' => 'Income tax and GST notices, disputes with banks, loan matters and the legal paperwork for sending money abroad.',
    'intro' => 'We handle the legal side of your money in India: replying to tax notices, disputes with banks, and the documents needed to sell assets and send money abroad, together with your chartered accountant.',
    'when' => ['You received an income tax or GST notice about your Indian income or property', 'A bank has frozen your account or refused a transaction', 'A loan or guarantee you signed has become a dispute', 'You need documents to send sale proceeds abroad'],
    'handle' => ['Replies to income tax and GST notices', 'Disputes with banks and NBFCs', 'Loan documentation and recovery matters', 'Legal documents for repatriation, with your chartered accountant', 'Tax appeals'],
    'docs' => ['The notice or letter you received', 'Bank statements and loan papers', 'Tax returns for the years concerned'],
    'answer' => ['What should an NRI do on receiving an income tax notice in India?', 'Read the notice to see what it asks for and the reply deadline, and do not ignore it. Gather the returns, bank statements and documents it refers to, and file a reply with supporting documents on the income tax portal before the due date. If an order is passed against you, it can be challenged by an appeal within the time allowed.'],
    'faqs' => [
      ['Do you file tax returns?', 'Tax returns and repatriation forms are filed by a chartered accountant. We handle notices, disputes and the legal documentation, and work with your CA.'],
      ['Can a bank freeze my NRI account?', 'Banks can restrict accounts for KYC gaps or on directions from authorities. We find out why and take it up with the bank or the authority.'],
    ],
  ],

    'business-company' => [
    'title' => 'Company Setup & Business in India', 'icon' => 'briefcase', 'group' => 'Corporate',
    'short' => 'Set up a company, LLP or partnership in India as an NRI, and keep it compliant.',
    'intro' => 'Many NRIs invest in a family business or start one in Tamil Nadu. We help you choose the right structure, register it, and keep up with the filings that protect you from penalties.',
    'when' => ['You want to start a business or invest in one in India', 'You are a director or partner in a family business and live abroad', 'Your company has missed filings or received a notice', 'You want to exit or close a business in India'],
    'handle' => ['Choosing between proprietorship, partnership, LLP and private limited company', 'Company and LLP registration', 'Shareholder, partnership and founder agreements', 'Annual compliance and filings, with your chartered accountant', 'Closing or winding up a business'],
    'docs' => ['Passport and address proof of the directors or partners', 'PAN or OCI details', 'Proposed business name and activity', 'Registered office address proof'],
    'answer' => ['Can an NRI start a company in India?', 'Yes. NRIs can set up and invest in Indian companies and LLPs under FEMA rules, mostly under the automatic route. Choose the right structure, register it with the Ministry of Corporate Affairs, obtain PAN, GST and any licences that apply, put agreements between founders in writing, and keep up with annual filings to avoid penalties.'],
    'faqs' => [
      ['Can I be a director while living abroad?', 'Yes. A company needs at least one director resident in India, but other directors can live abroad.'],
      ['Do I need a chartered accountant too?', 'Yes, for accounts, tax and many filings. We handle the legal documents and agreements and work alongside your CA.'],
    ],
  ],
  'contracts-ip' => [
    'title' => 'Contracts, Agreements & Trademarks', 'icon' => 'pen', 'group' => 'Corporate',
    'short' => 'Contracts drafted and reviewed, and your brand protected with a trademark in India.',
    'intro' => 'A clear written agreement prevents most disputes. We draft and review contracts for your dealings in India, and register trademarks so your brand is protected.',
    'when' => ['You are entering a deal, partnership or service agreement in India', 'You have been sent a contract to sign and want it checked', 'You want to protect your business name or logo in India', 'Someone is using your brand without permission'],
    'handle' => ['Drafting and review of contracts and agreements', 'Loan, investment and partnership agreements', 'Trademark search, application and registration', 'Replies to trademark objections and oppositions', 'Notices against misuse of your brand'],
    'docs' => ['Draft agreement or term sheet', 'Details of the parties', 'Your brand name and logo (for a trademark)', 'Examples of how you use the brand'],
    'answer' => ['How do I protect my brand in India?', 'Apply to register your trademark with the Trade Marks Registry, online through the IP India portal, in the classes that cover your goods or services. A registration lasts 10 years and can be renewed. Put agreements with partners, vendors and customers in writing, with clear payment, termination and dispute-resolution clauses.'],
    'faqs' => [
      ['Can I sign contracts electronically?', 'Many agreements can be signed electronically, but some documents, such as those for property, need stamping and physical signatures. We tell you which applies.'],
      ['How long does trademark registration take?', 'It depends on objections and oppositions. You can use the TM symbol once the application is filed.'],
    ],
  ],
];

$SERVICE_GROUPS = ['Property' => 'Buy, sell & register property', 'Care' => 'Property records & protection', 'Family' => 'Family & inheritance', 'Court' => 'Court cases & complaints', 'Corporate' => 'Corporate, money & business'];

// Step-by-step timeline shown on the service page ("How the work is done"). [step title, what happens]
$SERVICE_STEPS = [
  'property-verification' => [
    ['Share the property details', 'Send copies of the deeds you have, or just the survey number, door number and area.'],
    ['We collect the records', 'We obtain the Encumbrance Certificate, certified copies of earlier deeds and the revenue records.'],
    ['30-year title review', 'An advocate checks every transfer in the chain, the approvals, tax receipts and any pending cases or loans.'],
    ['Written legal opinion', 'You get a clear written opinion on whether the title is safe, and what must be fixed, explained on a video call.'],
  ],
  'property-purchase-sale' => [
    ['Title check and terms', 'We verify the title and agree the price, payment schedule and timelines with the other side.'],
    ['Sale agreement', 'We draft the sale agreement, so the advance and the deal terms are protected in writing.'],
    ['Power of attorney', 'If you cannot attend, you sign a power of attorney abroad and we get it stamped in Tamil Nadu.'],
    ['Registration', 'The sale deed is registered at the Sub-Registrar office, with stamp duty paid on the right value.'],
    ['After the sale', 'Patta and property tax are transferred, and we coordinate with your CA on TDS and repatriation.'],
  ],
  'property-registration' => [
    ['Documents and value check', 'We check the parent documents and the guideline value, and work out stamp duty and registration charges.'],
    ['Deed drafted', 'We draft the deed and send it to you for approval before anything is signed.'],
    ['Slot booked on TNREGINET', 'The deed details are entered online and a registration slot is booked at the Sub-Registrar office.'],
    ['Registration day', 'You, or your power of attorney holder, sign before the Sub-Registrar with two witnesses. We attend with you.'],
    ['Patta and records', 'We collect the registered deed and apply for patta, tax and EB name changes.'],
  ],
  'gift-settlement-release' => [
    ['Choose the right deed', 'On a video call we compare settlement, gift, release and will for your family and goals.'],
    ['Draft with conditions', 'We draft the deed, including any life interest or conditions you want, and share it for approval.'],
    ['Stamp duty worked out', 'We check whether concessional stamp duty for close family applies and calculate the charges.'],
    ['Registration', 'The deed is registered at the Sub-Registrar office, through your power of attorney if you are abroad.'],
    ['Records updated', 'Patta, property tax and EB are moved to the new owner\'s name.'],
  ],
  'power-of-attorney' => [
    ['Purpose agreed', 'We confirm exactly what the power of attorney must allow, and who will hold it.'],
    ['Draft sent to you', 'We email you a draft for your country, with signing instructions.'],
    ['Sign abroad', 'You sign before the Indian embassy or consulate, or before a notary with apostille.'],
    ['Courier to India', 'You courier the original to us.'],
    ['Stamped and registered', 'We get it stamped (adjudicated) within the time allowed and registered if it will be used for property.'],
  ],
  'home-loan-mortgage' => [
    ['Title checked first', 'We review the property title before you apply, so the bank\'s legal report has no surprises.'],
    ['Loan papers reviewed', 'We read the sanction letter and loan agreement and explain the terms that matter.'],
    ['Mortgage registered', 'The mortgage or deposit of title deeds is completed correctly at the time of the loan.'],
    ['Closure and release', 'When the loan is repaid, we collect the originals and register the release so the EC is clear.'],
  ],
  'property-documents' => [
    ['Tell us what you need', 'Patta, EC, certified copy, legal heir certificate or a name change: send the property details.'],
    ['Authorisation', 'You sign a simple authorisation, or use an existing power of attorney, so we can apply for you.'],
    ['Applications and follow-up', 'We apply online or at the taluk, Sub-Registrar or corporation office and follow up in person.'],
    ['Documents to you', 'You get scans on WhatsApp or email at once, and originals by courier.'],
  ],
  'agricultural-land' => [
    ['FEMA position checked', 'We confirm what you can and cannot do with the land as an NRI or OCI card holder.'],
    ['Revenue records', 'We check and correct the patta, chitta, adangal and FMB sketch, and transfer them to your name.'],
    ['Survey and boundary', 'The land is surveyed through the revenue department and the boundary is marked.'],
    ['Lease or sale', 'We draft a written lease, or handle the sale to a resident Indian buyer through registration.'],
  ],
  'property-protection' => [
    ['Records put in order', 'Patta, property tax and EB are checked and kept in your name, with dues paid up.'],
    ['Boundary and board', 'Fencing, boundary stones and an owner\'s name board are arranged where needed.'],
    ['Regular checks', 'Site visits with dated photos, and EC checks to catch any fraudulent sale or mortgage.'],
    ['Quick action', 'If anyone interferes, we send a legal notice and file a police complaint straight away.'],
  ],
  'property-disputes' => [
    ['Documents and evidence', 'Send your title deeds, patta and EC, with photos or videos of the problem.'],
    ['Legal notice', 'We send a legal notice to the encroacher or the other side, which often settles the matter.'],
    ['Police complaint', 'For forgery, cheating or trespass, we file a complaint with the police.'],
    ['Court and injunction', 'We file a civil suit and ask for an interim injunction to stop construction or sale while the case runs.'],
  ],
  'tenant-rental' => [
    ['Written agreement', 'We draft the rental agreement and register it with the Rent Authority.'],
    ['Notice when problems start', 'If rent stops or the tenant misuses the property, we send a legal notice.'],
    ['Rent Court', 'If the tenant does not respond, we apply to the Rent Court for eviction and arrears.'],
    ['Handover', 'We inspect the property at handover and settle the deposit against any dues or damage.'],
  ],
  'land-development' => [
    ['Builder and approvals checked', 'We check the builder\'s track record, approvals and RERA registration.'],
    ['Agreement negotiated', 'We draft or review the joint development agreement: your share, timelines and penalties.'],
    ['Registration', 'The agreement and a limited power of attorney for the builder are registered.'],
    ['If the builder defaults', 'We act under the agreement, before RERA, a consumer commission or a civil court.'],
  ],
];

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
  'Property Verification', 'Property Sale / Purchase', 'Property Registration', 'Gift / Settlement / Release Deed',
  'Power of Attorney', 'Home Loan / Mortgage', 'Property Documents', 'Agricultural Land', 'Property Protection',
  'Property Dispute / Encroachment', 'Tenant / Rental Problem', 'Land Development / Builder',
  'Legal Heir / Succession', 'Partition / Family Property', 'Divorce / Family',
  'Adoption', 'Will / Estate', 'Court Case', 'Criminal Case / Bail', 'Consumer Complaint',
  'Arbitration / Business Dispute', 'Tax / Repatriation', 'Company / Business Setup', 'Contracts / Trademark', 'Other',
];
$COUNTRIES = ['USA', 'United Kingdom', 'Canada', 'Australia', 'Singapore', 'Malaysia', 'UAE', 'Saudi Arabia',
  'Qatar', 'Kuwait', 'Oman', 'Bahrain', 'New Zealand', 'Germany', 'Other'];
