GET /invoices
This is the root for the invoice endpoint. From here you can navigate to draft and booked invoices, but also to a number of convenience endpoints such as ‘paid’ and ‘overdue’.

$.ajax({
    url: "https://restapi.e-conomic.com/invoices",
    dataType: "json",
    headers: {
        'X-AppSecretToken': "demo",
        'X-AgreementGrantToken': "demo",
        'Content-Type': "application/json"
    },
    type: "GET"
})
    .always(function (data) {
    $("#output").text(JSON.stringify(data, null, 4));
});
Schema name
invoices.get.schema.json

Return type
This method returns a single object

Required property
self

Properties
Name	Type	Format	Description
booked	string	uri	A reference to all booked invoices.
drafts	string	uri	A reference to all unbooked invoices.
notDue	string	uri	A reference to all not due invoices. Not due invoices are invoices where due date still hasn’t been surpassed. This includes invoices that are due today.
overdue	string	uri	A reference to all overdue invoices. Overdue invoices are unpaid invoices where due date has been surpassed.
paid	string	uri	A reference to all paid invoices. Paid invoices are invoices that has no remaining unpaid amount.
self	string	uri	A reference to the invoice resource.
sent	string	uri	A reference to all sent invoices.
totals	string	uri	A reference to the totals of all invoices.
unpaid	string	uri	A reference to all unpaid invoices. unpaid invoices are invoices that has a remaining unpaid amount
GET /invoices/drafts
This endpoint provides you with a collection of draft invoices. A draft invoice is an invoice that has not yet been booked. Think of it as a work-in-progress invoice that is not yet ready to be sent to a customer.

$.ajax({
    url: "https://restapi.e-conomic.com/invoices/drafts",
    dataType: "json",
    headers: {
        'X-AppSecretToken': "demo",
        'X-AgreementGrantToken': "demo",
        'Content-Type': "application/json"
    },
    type: "GET"
})
    .always(function (data) {
    $("#output").text(JSON.stringify(data, null, 4));
});
Schema name
invoices.drafts.get.schema.json

Return type
This method returns a collection of items. The containing items are described below.

Required properties
customer.self, deliveryLocation.self, paymentTerms.self, project.self, recipient.attention.self, recipient.vatZone.self, references.customerContact.customer.self, references.customerContact.self, references.salesPerson.self, references.vendorReference.self, self, templates.bookingInstructions, templates.self

Filterable properties
currency, customer.customerNumber, date, delivery.address, delivery.city, delivery.country, delivery.deliveryDate, delivery.deliveryTerms, delivery.zip, deliveryLocation.deliveryLocationNumber, draftInvoiceNumber, exchangeRate, lastUpdated, notes.heading, notes.textLine1, notes.textLine2, paymentTerms.paymentTermsNumber, recipient.address, recipient.city, recipient.country, recipient.ean, recipient.name, recipient.publicEntryNumber, recipient.zip, references.customerContact.customer.customerNumber, references.other, references.salesPerson.employeeNumber, references.vendorReference.employeeNumber, soap.currentInvoiceHandle.id

Sortable properties
currency, customer.customerNumber, date, delivery.address, delivery.city, delivery.country, delivery.deliveryDate, delivery.deliveryTerms, delivery.zip, deliveryLocation.deliveryLocationNumber, draftInvoiceNumber, exchangeRate, notes.heading, notes.textLine1, notes.textLine2, paymentTerms.paymentTermsNumber, recipient.address, recipient.city, recipient.country, recipient.ean, recipient.name, recipient.publicEntryNumber, recipient.zip, references.customerContact.customer.customerNumber, references.other, references.salesPerson.employeeNumber, references.vendorReference.employeeNumber, soap.currentInvoiceHandle.id

Default sorting
draftInvoiceNumber : ascending

Properties
Name	Type	Format	Read-only	Max length	Max value	Min value	Values	Description
costPriceInBaseCurrency	number							The total cost of the items on the invoice in the base currency of the agreement.
currency	string							The ISO 4217 currency code of the invoice.
customer	object							The customer being invoiced.
customer.customerNumber	integer				999999999	1		The customer id number. The customer id number can be either positive or negative, but it can’t be zero.
customer.self	string	uri						A unique reference to the customer resource.
date	string	full-date						Invoice issue date. Format according to ISO-8601 (YYYY-MM-DD).
delivery	object							The actual place of delivery for the goods on the invoice. This is usually the same place as the one referenced in the deliveryLocation property, but may be edited as required.
delivery.address	string			255				Street address where the goods must be delivered to the customer.
delivery.city	string			50				The city of the place of delivery
delivery.country	string			50				The country of the place of delivery
delivery.deliveryDate	string	full-date						The date of delivery.
delivery.deliveryTerms	string			100				Details about the terms of delivery.
delivery.zip	string			30				The zip code of the place of delivery.
deliveryLocation	object							A reference to the place of delivery for the goods on the invoice
deliveryLocation.deliveryLocationNumber	integer							A unique identifier for the delivery location.
deliveryLocation.self	string	uri						A unique reference to the delivery location resource.
draftInvoiceNumber	integer				999999999	1		A reference number for the draft invoice document. This is not the final invoice number. The final invoice number can’t be determined until the invoice is booked.
dueDate	string	full-date						The date the invoice is due for payment. Only used if the terms of payment is of type ‘duedate’, in which case it is mandatory. Format according to ISO-8601 (YYYY-MM-DD).
exchangeRate	number							The exchange rate between the invoice currency and the base currency of the agreement. The exchange rate expresses how much it will cost in base currency to buy 100 units of the invoice currency.
grossAmount	number							The total invoice amount in the invoice currency after all taxes and discounts have been applied. For a credit note this amount will be negative.
grossAmountInBaseCurrency	number							The total invoice amount in the base currency of the agreement after all taxes and discounts have been applied. For a credit note this amount will be negative.
lastUpdated	string	full-date	True					The last time the invoice was updated. The date is formatted according to ISO-8601.
marginInBaseCurrency	number							The difference between the cost price of the items on the invoice and the sales net invoice amount in base currency. For a credit note this amount will be negative.
marginPercentage	number							The margin expressed as a percentage. If the net invoice amount is less than the cost price this number will be negative.
netAmount	number							The total invoice amount in the invoice currency before all taxes and discounts have been applied. For a credit note this amount will be negative.
netAmountInBaseCurrency	number							The total invoice amount in the base currency of the agreement before all taxes and discounts have been applied. For a credit note this amount will be negative.
notes	object							Notes on the invoice.
notes.heading	string			250				The invoice heading. Usually displayed at the top of the invoice.
notes.textLine1	string			1000				The first line of supplementary text on the invoice. This is usually displayed right under the heading in a smaller font.
notes.textLine2	string			1000				The second line of supplementary text in the notes on the invoice. This is usually displayed as a footer on the invoice.
paymentTerms	object							The terms of payment for the invoice.
paymentTerms.daysOfCredit	integer					0		The number of days of credit on the invoice. This field is only valid if terms of payment is not of type ‘duedate
paymentTerms.name	string			50				The name of the payment terms.
paymentTerms.paymentTermsNumber	integer					1		A unique identifier of the payment term.
paymentTerms.paymentTermsType	Enum						net, invoiceMonth, paidInCash, prepaid, dueDate, factoring, invoiceWeekStartingSunday, invoiceWeekStartingMonday, creditcard	The type of payment term.
paymentTerms.self	string	uri						A unique reference to the payment term resource.
pdf	object		True					References to a pdf representation of this invoice.
pdf.download	string	uri						References a pdf representation of this invoice.
project	object							The project the invoice is connected to.
project.projectNumber	integer					1		A unique identifier of the project.
project.self	string	uri						A unique reference to the project resource.
recipient	object							The actual recipient of the invoice. This may be the same info found on the customer (and will probably be so in most cases) but it may also be a different recipient. For instance, the customer placing the order may be ACME Headquarters, but the recipient of the invoice may be ACME IT.
recipient.address	string			250				The street address of the actual recipient.
recipient.attention	object							The person to whom this invoice is addressed.
recipient.attention.customerContactNumber	integer							Unique identifier of the customer employee.
recipient.attention.self	string	uri						A unique reference to the customer employee.
recipient.city	string			250				The city of the actual recipient.
recipient.country	string			50				The country of the actual recipient.
recipient.cvr	string			40				The Corporate Identification Number of the recipient for example CVR in Denmark.
recipient.ean	string			13				The 'European Article Number’ of the actual recipient.
recipient.name	string			250				The name of the actual recipient.
recipient.nemHandelType	Enum						ean, corporateIdentificationNumber, pNumber, peppol	Chosen NemHandel type used for e-invoicing.
recipient.publicEntryNumber	string			40				The public entry number of the actual recipient.
recipient.vatZone	object							Recipient vat zone.
recipient.vatZone.self	string	uri						A unique reference to the vat zone.
recipient.vatZone.vatZoneNumber	integer							Unique identifier of the vat zone.
recipient.zip	string			50				The zip code of the actual recipient.
references	object							Customer and company references related to this invoice.
references.customerContact	object							The customer contact is a reference to the employee at the customer to contact regarding the invoice.
references.customerContact.customer	object							The customer this contact belongs to.
references.customerContact.customer.customerNumber	integer				999999999	1		The customer id number. The customer id number can be either positive or negative, but it can’t be zero.
references.customerContact.customer.self	string	uri						A unique reference to the customer resource.
references.customerContact.customerContactNumber	integer					1		Unique identifier of the customer contact.
references.customerContact.self	string	uri						A unique reference to the customer contact resource.
references.other	string			250				A text field that can be used to save any custom reference on the invoice.
references.salesPerson	object							The sales person is a reference to the employee who sold the goods on the invoice. This is also the person who is credited with this sale in reports.
references.salesPerson.employeeNumber	integer					1		Unique identifier of the employee.
references.salesPerson.self	string	uri						A unique reference to the employee resource.
references.vendorReference	object							A reference to any second employee involved in the sale.
references.vendorReference.employeeNumber	integer					1		Unique identifier of the employee.
references.vendorReference.self	string	uri						A unique reference to the employee resource.
roundingAmount	number							The total rounding error, if any, on the invoice in base currency.
self	string	uri						The unique self reference of the specific draft invoice.
soap	object							References a SOAP invoice handle.
soap.currentInvoiceHandle	object							The unique reference of the SOAP invoice handle.
soap.currentInvoiceHandle.id	integer							ID of the SOAP invoice handle.
templates	object		True					References to all templates on this draft invoice.
templates.bookingInstructions	string	uri						The self reference to the document to POST to /invoices/booked to book the invoice draft.
templates.self	string	uri						The self reference to the draft invoice templates resource.
vatAmount	number							The total amount of VAT on the invoice in the invoice currency. This will have the same sign as net amount
GET /invoices/drafts/:draftInvoiceNumber
This endpoint provides you with the entire document for a specific draft invoice.

$.ajax({
    url: "https://restapi.e-conomic.com/invoices/drafts/2",
    dataType: "json",
    headers: {
        'X-AppSecretToken': "demo",
        'X-AgreementGrantToken': "demo",
        'Content-Type': "application/json"
    },
    type: "GET"
})
    .always(function (data) {
    $("#output").text(JSON.stringify(data, null, 4));
});
Schema name
invoices.drafts.draftInvoiceNumber.get.schema.json

Return type
This method returns a single object

Required properties
customer.self, deliveryLocation.self, layout.self, lines.departmentalDistribution.self, lines.product.self, lines.unit.self, paymentTerms.self, project.self, recipient.attention.self, recipient.vatZone.self, references.customerContact.customer.self, references.customerContact.customerContactNumber, references.customerContact.self, references.salesPerson.self, references.vendorReference.self, self, templates.bookingInstructions, templates.self

Filterable properties
currency, customer.customerNumber, date, delivery.address, delivery.city, delivery.country, delivery.deliveryDate, delivery.deliveryTerms, delivery.zip, deliveryLocation.deliveryLocationNumber, draftInvoiceNumber, exchangeRate, lastUpdated, notes.heading, notes.textLine1, notes.textLine2, paymentTerms.paymentTermsNumber, recipient.address, recipient.city, recipient.country, recipient.ean, recipient.name, recipient.publicEntryNumber, recipient.zip, references.customerContact.customer.customerNumber, references.other, references.salesPerson.employeeNumber, references.vendorReference.employeeNumber, soap.currentInvoiceHandle.id

Sortable properties
currency, customer.customerNumber, date, delivery.address, delivery.city, delivery.country, delivery.deliveryDate, delivery.deliveryTerms, delivery.zip, deliveryLocation.deliveryLocationNumber, draftInvoiceNumber, exchangeRate, notes.heading, notes.textLine1, notes.textLine2, paymentTerms.paymentTermsNumber, recipient.address, recipient.city, recipient.country, recipient.ean, recipient.name, recipient.publicEntryNumber, recipient.zip, references.customerContact.customer.customerNumber, references.other, references.salesPerson.employeeNumber, references.vendorReference.employeeNumber, soap.currentInvoiceHandle.id

Properties
Name	Type	Format	Read-only	Max length	Max value	Min value	Values	Description
attachment	string	uri						A unique reference to the attachment file on the given draft invoice.
costPriceInBaseCurrency	number							The total cost of the items on the invoice in the base currency of the agreement.
currency	string							The ISO 4217 currency code of the invoice.
customer	object							The customer being invoiced.
customer.customerNumber	integer				999999999	1		The customer id number. The customer id number can be either positive or negative, but it can’t be zero.
customer.self	string	uri						A unique reference to the customer resource.
date	string	full-date						Invoice issue date. Format according to ISO-8601 (YYYY-MM-DD).
delivery	object							The actual place of delivery for the goods on the invoice. This is usually the same place as the one referenced in the deliveryLocation property, but may be edited as required.
delivery.address	string			255				Street address where the goods must be delivered to the customer.
delivery.city	string			50				The city of the place of delivery
delivery.country	string			50				The country of the place of delivery
delivery.deliveryDate	string	full-date						The date of delivery.
delivery.deliveryTerms	string			100				Details about the terms of delivery.
delivery.zip	string			30				The zip code of the place of delivery.
deliveryLocation	object							A reference to the place of delivery for the goods on the invoice
deliveryLocation.deliveryLocationNumber	integer							A unique identifier for the delivery location.
deliveryLocation.self	string	uri						A unique reference to the delivery location resource.
draftInvoiceNumber	integer				999999999	1		A reference number for the draft invoice document. This is not the final invoice number. The final invoice number can’t be determined until the invoice is booked.
dueDate	string	full-date						The date the invoice is due for payment. Only used if the terms of payment is of type ‘duedate’, in which case it is mandatory. Format according to ISO-8601 (YYYY-MM-DD).
exchangeRate	number							The exchange rate between the invoice currency and the base currency of the agreement. The exchange rate expresses how much it will cost in base currency to buy 100 units of the invoice currency.
grossAmount	number							The total invoice amount in the invoice currency after all taxes and discounts have been applied. For a credit note this amount will be negative.
grossAmountInBaseCurrency	number							The total invoice amount in the base currency of the agreement after all taxes and discounts have been applied. For a credit note this amount will be negative.
lastUpdated	string	full-date	True					The last time the invoice was updated. The date is formatted according to ISO-8601.
layout	object							Layout to be applied for draft invoices and other documents for this customer.
layout.layoutNumber	integer							The unique identifier of the layout.
layout.self	string	uri						A unique link reference to the layout item.
lines	array							An array containing the specific invoice lines.
lines.accrual	object							Accrual is used to allocate costs and/or revenues over several periods.
lines.accrual.endDate	string	full-date						The end date for the accrual. Format: YYYY-MM-DD.
lines.accrual.startDate	string	full-date						The start date for the accrual. Format: YYYY-MM-DD.
lines.departmentalDistribution	object							A departmental distribution defines which departments this entry is distributed between. This requires the departments module to be enabled.
lines.departmentalDistribution.departmentalDistributionNumber	integer					1		A unique identifier of the departmental distribution.
lines.departmentalDistribution.distributionType	string							Type of the distribution
lines.departmentalDistribution.self	string	uri						A unique reference to the departmental distribution resource.
lines.description	string			2500				A description of the product or service sold.
lines.discountPercentage	number							A line discount expressed as a percentage.
lines.lineNumber	integer					0		The line number is a unique number within the invoice.
lines.marginInBaseCurrency	number							The difference between the net price and the cost price on the invoice line in base currency.
lines.marginPercentage	number							The margin on the invoice line expressed as a percentage.
lines.product	object							The product or service offered on the invoice line.
lines.product.productNumber	string			25				The unique product number. This can be a stock keeping unit identifier (SKU).
lines.product.self	string	uri						A unique reference to the product resource.
lines.quantity	number							The number of units of goods on the invoice line.
lines.sortKey	integer					0		A sort key used to sort the lines in ascending order within the invoice.
lines.totalNetAmount	number							The total net amount on the draft invoice line in the draft invoice currency.
lines.unit	object							The unit of measure applied to the invoice line.
lines.unit.name	string			100				The name of the unit (e.g. ‘kg’ for weight or ‘l’ for volume).
lines.unit.self	string	uri						A unique reference to the unit resource.
lines.unit.unitNumber	integer					0		The unique identifier of the unit.
lines.unitCostPrice	number							The cost price of 1 unit of the goods or services in the invoice currency.
lines.unitNetPrice	number							The price of 1 unit of the goods or services on the invoice line in the invoice currency.
marginInBaseCurrency	number							The difference between the cost price of the items on the invoice and the sales net invoice amount in base currency. For a credit note this amount will be negative.
marginPercentage	number							The margin expressed as a percentage. If the net invoice amount is less than the cost price this number will be negative.
netAmount	number							The total invoice amount in the invoice currency before all taxes and discounts have been applied. For a credit note this amount will be negative.
netAmountInBaseCurrency	number							The total invoice amount in the base currency of the agreement before all taxes and discounts have been applied. For a credit note this amount will be negative.
notes	object							Notes on the invoice.
notes.heading	string			250				The invoice heading. Usually displayed at the top of the invoice.
notes.textLine1	string			1000				The first line of supplementary text on the invoice. This is usually displayed right under the heading in a smaller font.
notes.textLine2	string			1000				The second line of supplementary text in the notes on the invoice. This is usually displayed as a footer on the invoice.
paymentTerms	object							The terms of payment for the invoice.
paymentTerms.daysOfCredit	integer					0		The number of days of credit on the invoice. This field is only valid if terms of payment is not of type ‘duedate
paymentTerms.name	string			50				The name of the payment terms.
paymentTerms.paymentTermsNumber	integer					0		A unique identifier of the payment term.
paymentTerms.paymentTermsType	Enum						net, invoiceMonth, paidInCash, prepaid, dueDate, factoring, invoiceWeekStartingSunday, invoiceWeekStartingMonday, creditcard	The type of payment term.
paymentTerms.self	string	uri						A unique reference to the payment term resource.
pdf	object							References a pdf representation of this invoice.
pdf.download	string	uri						The unique reference of the pdf representation for this draft invoice.
project	object							The project the invoice is connected to.
project.projectNumber	integer					1		A unique identifier of the project.
project.self	string	uri						A unique reference to the project resource.
recipient	object							The actual recipient of the invoice. This may be the same info found on the customer (and will probably be so in most cases) but it may also be a different recipient. For instance, the customer placing the order may be ACME Headquarters, but the recipient of the invoice may be ACME IT.
recipient.address	string			250				The street address of the actual recipient.
recipient.attention	object							The person to whom this invoice is addressed.
recipient.attention.customerContactNumber	integer							Unique identifier of the customer employee.
recipient.attention.self	string	uri						A unique reference to the customer employee.
recipient.city	string			250				The city of the actual recipient.
recipient.country	string			50				The country of the actual recipient.
recipient.cvr	string			40				The Corporate Identification Number of the recipient for example CVR in Denmark.
recipient.ean	string			13				The 'European Article Number’ of the actual recipient.
recipient.name	string			250				The name of the actual recipient.
recipient.nemHandelType	Enum						ean, corporateIdentificationNumber, pNumber, peppol	Chosen NemHandel type used for e-invoicing.
recipient.publicEntryNumber	string			40				The public entry number of the actual recipient.
recipient.vatZone	object							Recipient vat zone.
recipient.vatZone.self	string	uri						A unique reference to the vat zone.
recipient.vatZone.vatZoneNumber	integer							Unique identifier of the vat zone.
recipient.zip	string			50				The zip code of the actual recipient.
references	object							Customer and company references related to this invoice.
references.customerContact	object							The customer contact is a reference to the employee at the customer to contact regarding the invoice.
references.customerContact.customer	object							The customer this contact belongs to.
references.customerContact.customer.customerNumber	integer				999999999	1		The customer id number. The customer id number can be either positive or negative, but it can’t be zero.
references.customerContact.customer.self	string	uri						A unique reference to the customer resource.
references.customerContact.customerContactNumber	integer					0		Unique identifier of the customer contact.
references.customerContact.self	string	uri						A unique reference to the customer contact resource.
references.other	string			250				A text field that can be used to save any custom reference on the invoice.
references.salesPerson	object							The sales person is a reference to the employee who sold the goods on the invoice. This is also the person who is credited with this sale in reports.
references.salesPerson.employeeNumber	integer					1		Unique identifier of the employee.
references.salesPerson.self	string	uri						A unique reference to the employee resource.
references.vendorReference	object							A reference to any second employee involved in the sale.
references.vendorReference.employeeNumber	integer					1		Unique identifier of the employee.
references.vendorReference.self	string	uri						A unique reference to the employee resource.
roundingAmount	number							The total rounding error, if any, on the invoice in base currency.
self	string	uri						The unique self reference of the draft invoice.
soap	object							References a SOAP invoice handle.
soap.currentInvoiceHandle	object							The unique reference of the SOAP invoice handle.
soap.currentInvoiceHandle.id	integer							ID of the SOAP invoice handle.
templates	object		True					References to all templates on this draft invoice.
templates.bookingInstructions	string	uri						The self reference to the document to POST to /invoices/booked to book the invoice draft.
templates.self	string	uri						The self reference to the draft invoice templates resource.
vatAmount	number							The total amount of VAT on the invoice in the invoice currency. This will have the same sign as net amount



DELETE /invoices/drafts/
Deletes all draft invoices. This endpoint supports filters.

The delete operation will return a status message that looks as follows.

{ 
  "message": "Deleted 4 invoices.",
  "deletedCount": 4,
  "deletedItems": [
    { 
      "draftInvoiceNumber": 1, 
      "self": "https://restapi.e-conomic.com/invoices/drafts/1"
    },
    {
      "draftInvoiceNumber": 2,
      "self": "https://restapi.e-conomic.com/invoices/drafts/2"
    },
    { 
      "draftInvoiceNumber": 3,
      "self": "https://restapi.e-conomic.com/invoices/drafts/3"
    },
    { 
      "draftInvoiceNumber": 4, 
      "self": "https://restapi.e-conomic.com/invoices/drafts/4"
    }
  ]
}
DELETE /invoices/drafts/:draftInvoiceNumber
Deletes a draft invoice. The delete operation will return a status message that looks as follows if successful.

{ 
  "message": "Deleted invoice.",
  "deletedCount": 1,
  "deletedItems": [
    { 
      "draftInvoiceNumber": 1, 
      "self": "https://restapi.e-conomic.com/invoices/drafts/1"
    }
  ]
}
POST /invoices/booked/
Books a draft invoice. If the operation is successful, this returns the full booked invoice.

In order to book an invoice post a draftInvoice wrapped in an object as such:

{
    "draftInvoice": {
        "draftInvoiceNumber": 2,
        "self": "https://restapi.e-conomic.com/invoices/drafts/2"
    }
}
var headers = {
  'X-AppSecretToken': "YourAppSecretToken",
  'X-AgreementGrantToken': "YourAgreementGrantToken",
  'Content-Type': "application/json"
};

var draftInvoiceBookRequest = {
  "draftInvoice": {
    "draftInvoiceNumber": 1
  }
}

$(document).ready(function() {
  $('#input').text(JSON.stringify(setting, null, 4));
  $.ajax({
    url: "https://restapi.e-conomic.com/invoices/booked",
    dataType: "json",
    headers: headers,
    data: JSON.stringify(draftInvoiceBookRequest),
    contentType: 'application/json; charset=UTF-8',
    type: "POST"
  }).always(function(data) {
    $('#output').text(JSON.stringify(data, null, 4));
  });
});
Additionally, you can specify with which number the invoice is booked, by adding a “bookWithNumber” property:

{
    "draftInvoice": {
        "draftInvoiceNumber": 2,
        "self": "https://restapi.e-conomic.com/invoices/drafts/2"
    },
    "bookWithNumber": 7
}
Lastly, you can specify if and how the invoice should be sent to the recipient, by adding a “sendBy” property. This property is an enum and can have the following values:

none
ean
Email
If this property is omitted, it will default to not sending the invoice after booking it.

{
    "draftInvoice": {
        "draftInvoiceNumber": 2,
        "self": "https://restapi.e-conomic.com/invoices/drafts/2"
    },
    "bookWithNumber": 7,
    "sendBy": "ean"
}
The invoice will only be sent if the booking is successful. Once the invoice has been sent it can be found at /invoices/sent.

Send via email
You can send your invoices via email when booking them. The invoice will be sent automatically after successful booking.

To send an invoice via email it must meet the following conditions:

A contact email address must be configured for the company/agreement
At least one email recipient must be available. Email recipients are determined from:
Customer’s default invoice recipient field (DefaultInvoiceRecipient) or customer’s email address
Contact persons with email addresses who have the “Receive invoices” option enabled
Invoice’s recipient email fields (AttEmail or YourRefEmail)
{
    "draftInvoice": {
        "draftInvoiceNumber": 2,
        "self": "https://restapi.e-conomic.com/invoices/drafts/2"
    },
    "bookWithNumber": 7,
    "sendBy": "Email"
}
Email templates

When sending invoices via email, the system automatically uses the default email template configured for invoices (or credit notes). The email template controls:

Subject and body: The email subject and body text, which can include merge fields that are automatically replaced with invoice data (e.g., [FakturaNr] for invoice number, [DebitorNavn] for customer name)
Attachments and links: Whether to include the invoice PDF as an attachment, as a link, or both. If no attachment or link option is selected in the template, the system defaults to including both PDF link and attachment
Encryption: Whether the email should be encrypted
OIO XML: Options to include OIO XML (structured invoice data) as attachment or link
The email template is retrieved automatically based on the document type (invoice or credit note). If no template is configured, a default template is used.

EAN
You can send your invoices electronically via EAN (European Article Numbering) also known as NemHandel. This method of invoicing is required in order to bill public institutions in Denmark.

To send an invoice via EAN it must meet the following conditions:

A valid CVR number must be defined in the agreement configuration
A valid EAN number must exist on the customer
Contact person on the customer must be provided
Contact person on the invoice must be provided
Company has to be a paying customer (non-demo)
EAN invoices are only valid for the Danish agreements
Schema name



{
	"$schema": "http://json-schema.org/draft-03/schema#",
	"title": "Journals schema",
	"description": "A schema for retrieving available endpoints of journals.",
	"type": "object",
	"restdocs": "http://restdocs.e-conomic.com/#get-journals",
	"properties": {
		"collection": {
			"type": "array",
			"description": "The array containing all journals on the agreement among with their settings.",
			"items": {
				"title": "Journal",
				"type": "object",
				"description": "A specific journal.",
				"properties": {
					"name": {
						"title": "Journal",
						"type": "string",
						"sortable": true,
						"filterable": true,
						"description": "The name of the journal"
					},
					"settings": {
						"type": "object",
						"description": "Settings of the journal.",
						"properties": {
							"voucherNumbers": {
								"type": "object",
								"description": "Settings connected with voucher numbering.",
								"properties": {
									"minimumVoucherNumber": {
										"type": "integer",
										"minimum": 0,
										"description": "Minimum voucher number defined in settings."
									},
									"maximumVoucherNumber": {
										"type": "integer",
										"maximum": 999999999,
										"description": "Maximum voucher number defined in settings."
									}
								}
							},
							"entryTypeRestrictedTo": {
								"enum": ["financeVoucher", "supplierInvoice", "supplierPayment", "customerPayment", "manualCustomerInvoice"],
								"description": "Allowed entry type on given journal."
							},
							"contraAccounts": {
								"type": "object",
								"description": "Default contra account for given entry type",
								"properties": {
									"customerPayments": {
										"type": "object",
										"description": "Default contra account for the customer payment",
										"properties": {
											"accountNumber": {
												"type": "integer",
												"description": "Account number used for registering customer payment entry type"
											},
											"self": {
												"type": "string",
												"format": "uri",
												"description": "The unique self reference of the account resource.",
												"required": true
											}
										}
									},
									"supplierPayments": {
										"type": "object",
										"description": "Default contra account for the supplier payment",
										"properties": {
											"accountNumber": {
												"type": "integer",
												"description": "Account number used for registering supplier payment entry type"
											},
											"self": {
												"type": "string",
												"format": "uri",
												"description": "The unique self reference of the account resource.",
												"required": true
											}
										}
									},
									"financeVouchers": {
										"type": "object",
										"description": "Default contra account for the finance voucher",
										"properties": {
											"accountNumber": {
												"type": "integer",
												"description": "Account number used for registering finance voucher entry type"
											},
											"self": {
												"type": "string",
												"format": "uri",
												"description": "The unique self reference of the account resource.",
												"required": true
											}
										}
									}
								}
							}
						}
					},
					"vouchers": {
						"type": "string",
						"format": "uri",
						"description": "A link to the collection of vouchers on the given journal, categorized according to the type."
					},
					"entries": {
						"type": "string",
						"format": "uri",
						"description": "A link to the collection of entries in the given journal, regardless of their type."
					},
					"templates": {
						"type": "object",
						"description": "Templates allowing easy entry creation.",
						"properties": {
							"financeVoucher": {
								"type": "string",
								"format": "uri",
								"description": "The unique reference to the finance voucher template"
							},
							"manualCustomerInvoice": {
								"type": "string",
								"format": "uri",
								"description": "The unique reference to the manual customer invoice template"
							},
							"self": {
								"type": "string",
								"format": "uri",
								"description": "A unique link reference to the templates resource.",
								"required": true
							}
						}
					},
					"journalNumber": {
						"type": "integer",
						"sortable": true,
						"filterable": true,
						"description": "Unique journal number"
					},
					"metaData": {
						"type": "object",
						"description": "Information about possible actions, endpoints and resource paths related to the endpoint."
					},
					"pagination": {
						"type": "object",
						"description": "Information about the pagination."
					},
					"self": {
						"type": "string",
						"format": "uri",
						"description": "The unique self reference of the jounrnals collection.",
						"required": true
					}
				}
			}
		},
		"metaData": {
			"type": "object",
			"description": "Information about possible actions, endpoints and resource paths related to the endpoint."
		},
		"pagination": {
			"type": "object",
			"description": "Information about the pagination."
		},
		"self": {
			"type": "string",
			"format": "uri",
			"description": "The unique self reference of the journals collection.",
			"required": true
		}
	}
}

{
  "$schema": "http://json-schema.org/draft-03/schema#",
  "title": "Journal Voucher post schema",
  "description": "A schema for creating a journal entry.",
  "type": "object",
  "restdocs": "http://restdocs.e-conomic.com/#post-journal-voucher",
  "properties": {
    "voucherNumber": {
      "type": "number",
      "minimum": 1,
      "maximum": 999999999,
      "description": "Journal voucher number must be between 1-999999999. Together with the accountingYear it is a unique identifier for the voucher."
    },
    "accountingYear": {
      "type": "object",
      "description": "The accounting year the voucher belongs to. Together with the voucherNumber it is a unique identifier for the voucher.",
      "required": true,
      "properties": {
        "year": {
          "type": "string",
          "description": "A unique identifier of the accounting year."
        },
        "self": {
          "type": "string",
          "format": "uri",
          "description": "A unique reference to the accounting year resource."
        }
      }
    },
    "journal": {
      "type": "object",
      "description": "The journal the voucher belongs to.",
      "properties": {
        "journalNumber": {
          "type": "number",
          "description": "Journal number that must be at least 1.",
          "minimum": 1
        },
        "self": {
          "type": "string",
          "format": "uri",
          "description": "A unique reference to the journal resource."
        }
      }
    },
    "entries": {
      "type": "object",
      "description": "Entries, separated by type, for the journal.",
      "properties": {
        "financeVouchers": {
          "type": "array",
          "description": "An array containing finance vouchers.",
          "items": {
            "type": "object",
            "description": "Finance Voucher entry.",
            "properties": {
              "text": {
                "type": "string",
                "maxLength": 250,
                "description": "Entry description."
              },
              "journal": {
                "type": "object",
                "description": "The journal the voucher belongs to.",
                "properties": {
                  "journalNumber": {
                    "type": "number",
                    "description": "Journal number that must be at least 1.",
                    "minimum": 1
                  },
                  "self": {
                    "type": "string",
                    "format": "uri",
                    "description": "A unique reference to the journal resource."
                  }
                }
              },
              "amount": {
                "type": "number",
                "maxDecimal": 2,
                "required": true
              },
              "contraAccount": {
                "type": "object",
                "description": "The account used for the funds.",
                "properties": {
                  "accountNumber": {
                    "type": "integer",
                    "minimum": 1,
                    "description": "The account number."
                  },
                  "self": {
                    "type": "string",
                    "format": "uri",
                    "description": "A unique reference to the account resource."
                  }
                }
              },
              "contraVatAccount": {
                "type": "object",
                "description": "The account for VAT.",
                "properties": {
                  "vatCode": {
                    "type": "string",
                    "maxLength": 5,
                    "description": "The unique identifier of the contra vat account."
                  },
                  "self": {
                    "type": "string",
                    "format": "uri",
                    "description": "A unique link reference to the contraVatAccount item."
                  }
                }
              },
              "costType": {
                "type": "object",
                "description": "The cost type for this entity.",
                "properties": {
                  "costTypeNumber": {
                    "type": "integer",
                    "description": "The unique identifier of the cost type."
                  },
                  "self": {
                    "type": "string",
                    "format": "uri",
                    "description": "A unique link reference to the cost type.",
                    "required": false
                  }
                }
              },
              "currency": {
                "type": "object",
                "description": "The currency for the entry.",
                "properties": {
                  "code": {
                    "type": "string",
                    "pattern": "[a-zA-Z]{3}",
                    "description": "The ISO 4217 3-letter currency code of the entry."
                  },
                  "self": {
                    "type": "string",
                    "format": "uri",
                    "description": "A unique link reference to the currency item."
                  }
                }
              },
              "date": {
                "type": "string",
                "format": "full-date",
                "pattern": "\\d{4}-\\d{2}-\\d{2}",
                "required": true,
                "description": "Entry date. Format according to ISO-8601 (YYYY-MM-DD)."
              },
							"departmentalDistribution": {
								"type": "object",
								"description": "A departmental distribution defines which departments this entry is distributed between. This requires the departments module to be enabled.",
								"properties": {
									"departmentalDistributionNumber": {
										"type": "integer",
										"minimum": 1,
										"description": "A unique identifier of the departmental distribution."
									},
									"distributionType": {
										"type": "string",
										"description": "Type of the distribution"
									},
									"self": {
										"type": "string",
										"format": "uri",
										"description": "A unique reference to the departmental distribution resource."
									}
								}
							},
              "employee": {
                "type": "object",
                "description": "Employee that this entry is related to. Requires Project module",
                "properties": {
                  "employeeNumber": {
                    "type": "integer",
                    "minimum": 1,
                    "description": "A unique numerical identifier with a maximum of 9 digits."
                  },
                  "self": {
                    "type": "string",
                    "format": "uri",
                    "description": "A unique link reference to the employee item."
                  }
                }
              },
              "exchangeRate": {
                "type": "number",
                "maxDecimals": 6,
                "description": "The exchange rate between the base currency and the invoice currency."
              },
              "entryType": {
								"enum": ["financeVoucher"],
                "description": "Type of the journal entry. This is automatically set to financeVoucher."
              },
              "voucher": {
                "type": "object",
                "description": "Voucher that the entry belongs to.",
                "properties": {
                  "voucherNumber": {
                    "type": "number",
                    "minimum": 1,
                    "maximum": 999999999,
                    "description": "Journal voucher number must be between 1-999999999."
                  },
                  "self": {
                    "type": "string",
                    "format": "uri",
                    "description": "A unique link reference to the voucher item."
                  }
                }
              },
              "contraVatAmount": {
                "type": "number",
                "maxDecimal": 2,
                "description": "The amount of VAT on the entry on the contra account."
              },
              "contraVatAmountInBaseCurrency": {
                "type": "number",
                "maxDecimal": 2,
                "description": "The amount of VAT on the entry on the contra account in base currency."
              },
              "amountBaseCurrency": {
                "type": "number",
                "maxDecimal": 2,
                "description": "The amount in base currency."
              },
              "remainder": {
                "type": "number",
                "maxDecimal": 2,
                "readonly": true,
                "description": "Remaining amount to be paid."
              },
              "remainderInDefaultCurrency": {
                "type": "number",
                "maxDecimal": 2,
                "readonly": true,
                "description": "Remaining amount to be paid in default currency."
              },
              "account": {
                "type": "object",
                "description": "The account used by the entry.",
                "properties": {
                  "accountNumber": {
                    "type": "integer",
                    "minimum": 1,
                    "description": "The account number."
                  },
                  "self": {
                    "type": "string",
                    "format": "uri",
                    "description": "A unique reference to the account resource."
                  }
                }
              },
              "project": {
                "type": "object",
                "description": "The project the entry is connected to.",
                "properties": {
                  "projectNumber": {
                    "type": "integer",
                    "minimum": 1,
                    "description": "A unique identifier of the project."
                  },
                  "self": {
                    "type": "string",
                    "format": "uri",
                    "description": "A unique reference to the project resource."
                  }
                }
              },
              "vatAccount": {
                "type": "object",
                "description": "The account for VAT.",
                "properties": {
                  "vatCode": {
                    "type": "string",
                    "maxLength": 5,
                    "description": "The unique identifier of the vat account."
                  },
                  "self": {
                    "type": "string",
                    "format": "uri",
                    "description": "A unique link reference to the vatAccount item."
                  }
                }
              },
              "vatAmount": {
                "type": "number",
                "maxDecimal": 2,
                "description": "The amount of VAT on the entry. Used if the entry has a VAT account."
              },
              "vatAmountBaseCurrency": {
                "type": "number",
                "maxDecimal": 2,
                "description": "The amount of VAT on the voucher in base currency."
              },
              "quantity1": {
                "type": "number",
                "maxDecimal": 2,
                "description": "Requires dimension module."
              },
              "quantity2": {
                "type": "number",
                "maxDecimal": 2,
                "description": "Requires dimension module."
              },
              "unit1": {
                "type": "object",
                "description": "The first unit of measure applied to the entry. Requires dimension module.",
                "properties": {
                  "unitNumber": {
                    "type": "integer",
                    "description": "The unique identifier of the unit.",
                    "minimum": 0
                  },
                  "self": {
                    "type": "string",
                    "format": "uri",
                    "description": "A unique reference to the unit resource."
                  }
                }
              },
              "unit2": {
                "type": "object",
                "description": "The second unit of measure applied to the entry. Requires dimension module.",
                "properties": {
                  "unitNumber": {
                    "type": "integer",
                    "description": "The unique identifier of the unit.",
                    "minimum": 0
                  },
                  "self": {
                    "type": "string",
                    "format": "uri",
                    "description": "A unique reference to the unit resource."
                  }
                }
              }
            }
          }
        },
        "customerPayments": {
          "type": "array",
          "description": "An array containing customer payments.",
          "items": {
            "type": "object",
            "description": "Customer Payment entry.",
            "properties": {
              "text": {
                "type": "string",
                "maxLength": 250,
                "description": "Entry description."
              },
              "journal": {
                "type": "object",
                "description": "The journal the voucher belongs to.",
                "properties": {
                  "journalNumber": {
                    "type": "number",
                    "description": "Journal number that must be at least 1.",
                    "minimum": 1
                  },
                  "self": {
                    "type": "string",
                    "format": "uri",
                    "description": "A unique reference to the journal resource."
                  }
                }
              },
              "amount": {
                "type": "number",
                "maxDecimal": 2,
                "required": true,
                "description": "Defining whether it is a debit or credit can be done by prefixing the amount with the '-' (minus) sign."
              },
              "contraAccount": {
                "type": "object",
                "description": "The account used for the funds. Either 'customer' or 'contraAccount' is required.",
                "properties": {
                  "accountNumber": {
                    "type": "integer",
                    "minimum": 1,
                    "description": "The account number."
                  },
                  "self": {
                    "type": "string",
                    "format": "uri",
                    "description": "A unique reference to the account resource."
                  }
                }
              },
              "contraVatAccount": {
                "type": "object",
                "description": "The account for VAT.",
                "properties": {
                  "vatCode": {
                    "type": "string",
                    "maxLength": 5,
                    "description": "The unique identifier of the contra vat account."
                  },
                  "self": {
                    "type": "string",
                    "format": "uri",
                    "description": "A unique link reference to the contraVatAccount item."
                  }
                }
              },
              "currency": {
                "type": "object",
                "description": "The currency for the entry.",
                "properties": {
                  "code": {
                    "type": "string",
                    "pattern": "[a-zA-Z]{3}",
                    "description": "The ISO 4217 3-letter currency code of the entry."
                  },
                  "self": {
                    "type": "string",
                    "format": "uri",
                    "description": "A unique link reference to the currency item."
                  }
                }
              },
              "date": {
                "type": "string",
                "format": "full-date",
                "pattern": "\\d{4}-\\d{2}-\\d{2}",
                "required": true,
                "description": "Entry date. Format according to ISO-8601 (YYYY-MM-DD)."
              },
							"departmentalDistribution": {
								"type": "object",
								"description": "A departmental distribution defines which departments this entry is distributed between. This requires the departments module to be enabled.",
								"properties": {
									"departmentalDistributionNumber": {
										"type": "integer",
										"minimum": 1,
										"description": "A unique identifier of the departmental distribution."
									},
									"distributionType": {
										"type": "string",
										"description": "Type of the distribution"
									},
									"self": {
										"type": "string",
										"format": "uri",
										"description": "A unique reference to the departmental distribution resource."
									}
								}
							},
              "employee": {
                "type": "object",
                "description": "Employee that this entry is related to. Requires Project module",
                "properties": {
                  "employeeNumber": {
                    "type": "integer",
                    "minimum": 1,
                    "description": "A unique numerical identifier with a maximum of 9 digits."
                  },
                  "self": {
                    "type": "string",
                    "format": "uri",
                    "description": "A unique link reference to the employee item."
                  }
                }
              },
              "exchangeRate": {
                "type": "number",
                "maxDecimals": 6,
                "description": "The exchange rate between the base currency and the invoice currency."
              },
              "entryType": {
								"enum": ["customerPayment"],
                "description": "Type of the journal entry. This is automatically set to customerPayment."
              },
              "voucher": {
                "type": "object",
                "description": "Voucher that the entry belongs to.",
                "properties": {
                  "voucherNumber": {
                    "type": "number",
                    "minimum": 1,
                    "maximum": 999999999,
                    "description": "Journal voucher number must be between 1-999999999."
                  },
                  "self": {
                    "type": "string",
                    "format": "uri",
                    "description": "A unique link reference to the voucher item."
                  }
                }
              },
              "contraVatAmount": {
                "type": "number",
                "maxDecimal": 2,
                "description": "The amount of VAT on the entry on the contra account."
              },
              "contraVatAmountInBaseCurrency": {
                "type": "number",
                "maxDecimal": 2,
                "description": "The amount of VAT on the entry on the contra account in base currency."
              },
              "amountBaseCurrency": {
                "type": "number",
                "maxDecimal": 2,
                "description": "The amount in base currency."
              },
              "remainder": {
                "type": "number",
                "maxDecimal": 2,
                "readonly": true,
                "description": "Remaining amount to be paid."
              },
              "remainderInDefaultCurrency": {
                "type": "number",
                "maxDecimal": 2,
                "readonly": true,
                "description": "Remaining amount to be paid in default currency."
              },
              "customer": {
                "type": "object",
                "description": "The customer this entry is based on. Either 'customer' or 'contraAccount' is required.",
                "properties": {
                  "customerNumber": {
                    "type": "integer",
                    "maximum": 999999999,
                    "minimum": 1,
                    "description": "The customer number is a positive unique numerical identifier with a maximum of 9 digits."
                  },
                  "self": {
                    "type": "string",
                    "format": "uri",
                    "description": "A unique reference to the customer resource."
                  }
                }
              },
              "customerInvoice": {
                "type": "integer",
                "minimum": 1,
                "description": "Customer invoice number."
              }
            }
          }
        },
        "supplierInvoices": {
          "type": "array",
          "description": "An array containing finance vouchers.",
          "items": {
            "type": "object",
            "description": "Supplier Invoice entry.",
            "properties": {
              "text": {
                "type": "string",
                "maxLength": 250,
                "description": "Entry description."
              },
              "journal": {
                "type": "object",
                "description": "The journal the voucher belongs to.",
                "properties": {
                  "journalNumber": {
                    "type": "number",
                    "description": "Journal number that must be at least 1.",
                    "minimum": 1
                  },
                  "self": {
                    "type": "string",
                    "format": "uri",
                    "description": "A unique reference to the journal resource."
                  }
                }
              },
              "amount": {
                "type": "number",
                "maxDecimal": 2,
                "required": true
              },
              "contraAccount": {
                "type": "object",
                "description": "The account used for the funds. Either 'supplier' or 'contraAccount' is required.",
                "properties": {
                  "accountNumber": {
                    "type": "integer",
                    "minimum": 1,
                    "description": "The account number."
                  },
                  "self": {
                    "type": "string",
                    "format": "uri",
                    "description": "A unique reference to the account resource."
                  }
                }
              },
              "contraVatAccount": {
                "type": "object",
                "description": "The account for VAT.",
                "properties": {
                  "vatCode": {
                    "type": "string",
                    "maxLength": 5,
                    "description": "The unique identifier of the contra vat account."
                  },
                  "self": {
                    "type": "string",
                    "format": "uri",
                    "description": "A unique link reference to the contraVatAccount item."
                  }
                }
              },
              "costType": {
                "type": "object",
                "description": "The cost type for this entity.",
                "properties": {
                  "costTypeNumber": {
                    "type": "integer",
                    "description": "The unique identifier of the cost type."
                  },
                  "self": {
                    "type": "string",
                    "format": "uri",
                    "description": "A unique link reference to the cost type.",
                    "required": false
                  }
                }
              },
              "currency": {
                "type": "object",
                "description": "The currency for the entry.",
                "properties": {
                  "code": {
                    "type": "string",
                    "pattern": "[a-zA-Z]{3}",
                    "description": "The ISO 4217 3-letter currency code of the entry."
                  },
                  "self": {
                    "type": "string",
                    "format": "uri",
                    "description": "A unique link reference to the currency item."
                  }
                }
              },
              "date": {
                "type": "string",
                "format": "full-date",
                "pattern": "\\d{4}-\\d{2}-\\d{2}",
                "required": true,
                "description": "Entry date. Format according to ISO-8601 (YYYY-MM-DD)."
              },
							"departmentalDistribution": {
								"type": "object",
								"description": "A departmental distribution defines which departments this entry is distributed between. This requires the departments module to be enabled.",
								"properties": {
									"departmentalDistributionNumber": {
										"type": "integer",
										"minimum": 1,
										"description": "A unique identifier of the departmental distribution."
									},
									"distributionType": {
										"type": "string",
										"description": "Type of the distribution"
									},
									"self": {
										"type": "string",
										"format": "uri",
										"description": "A unique reference to the departmental distribution resource."
									}
								}
							},
              "employee": {
                "type": "object",
                "description": "Employee that this entry is related to. Requires Project module",
                "properties": {
                  "employeeNumber": {
                    "type": "integer",
                    "minimum": 1,
                    "description": "A unique numerical identifier with a maximum of 9 digits."
                  },
                  "self": {
                    "type": "string",
                    "format": "uri",
                    "description": "A unique link reference to the employee item."
                  }
                }
              },
              "exchangeRate": {
                "type": "number",
                "maxDecimals": 6,
                "description": "The exchange rate between the base currency and the invoice currency."
              },
              "entryType": {
								"enum": ["supplierInvoice"],
                "description": "Type of the journal entry. This is automatically set to supplierInvoice."
              },
              "voucher": {
                "type": "object",
                "description": "Voucher that the entry belongs to.",
                "properties": {
                  "voucherNumber": {
                    "type": "number",
                    "minimum": 1,
                    "maximum": 999999999,
                    "description": "Journal voucher number must be between 1-999999999."
                  },
                  "self": {
                    "type": "string",
                    "format": "uri",
                    "description": "A unique link reference to the voucher item."
                  }
                }
              },
              "contraVatAmount": {
                "type": "number",
                "maxDecimal": 2,
                "description": "The amount of VAT on the entry on the contra account."
              },
              "contraVatAmountInBaseCurrency": {
                "type": "number",
                "maxDecimal": 2,
                "description": "The amount of VAT on the entry on the contra account in base currency."
              },
              "amountBaseCurrency": {
                "type": "number",
                "maxDecimal": 2,
                "description": "The amount in base currency."
              },
              "remainder": {
                "type": "number",
                "maxDecimal": 2,
                "readonly": true,
                "description": "Remaining amount to be paid."
              },
              "remainderInDefaultCurrency": {
                "type": "number",
                "maxDecimal": 2,
                "readonly": true,
                "description": "Remaining amount to be paid in default currency."
              },
              "supplier": {
                "type": "object",
                "description": "The supplier is the vendor from whom you buy your goods. Either 'supplier' or 'contraAccount' is required.",
                "properties": {
                  "supplierNumber": {
                    "type": "integer",
                    "description": "The supplier number is a positive unique numerical identifier with a maximum of 9 digits.",
                    "maximum": 999999999,
                    "minimum": 1
                  },
                  "self": {
                    "type": "string",
                    "format": "uri",
                    "description": "A unique self reference of the supplier."
                  }
                }
              },
              "supplierInvoiceNumber": {
                "type": "string",
                "maxLength": 30,
                "description": "The unique identifier of the supplier invoice gotten from the supplier."
              },
              "paymentDetails": {
                "type": "object",
                "description": "Payment details associated with the supplier invoice. Each payment detail contains two keys that are required. For the +71 type, fiSupplierNo and ocrLine is expected. For the +73 type, fiSupplierNo and message is expected. For the +04 type, giroAccount and ocrLine is expected. For the bank transfer type, accountNo and message is expected. For the IBAN type, ibanSwift and message is expected. For the +75 type, fiSupplierNo and ocrLineMessage is expected. Please refer to the schema for validation rules details.",
                "properties": {
                  "paymentType": {
                    "type": "object",
                    "description": "A specific payment type on the entry.",
										"oneOf": [{
                        "properties": {
                          "fiSupplierNo": {
                            "type": "string",
                            "required": true
                          },
                          "ocrLine": {
                            "type": "string",
                            "minLength": 15,
                            "maxLength": 15,
                            "required": true
                          }
                        }
										}, {
                        "properties": {
                          "fiSupplierNo": {
                            "type": "string",
                            "required": true
                          },
                          "message": {
                            "type": "string",
                            "minLength": 5,
                            "maxLength": 100,
                            "required": true
                          }
                        }
										}, {
                        "properties": {
                          "giroAccount": {
                            "type": "string",
                            "required": true
                          },
                          "ocrLine": {
                            "type": "string",
                            "minLength": 16,
                            "maxLength": 16,
                            "required": true
                          }
                        }
										}, {
                        "properties": {
                          "accountNo": {
                            "type": "string",
                            "required": true
                          },
                          "message": {
                            "type": "string",
                            "minLength": 5,
                            "maxLength": 100,
                            "required": true
                          }
                        }
										}, {
                        "properties": {
                          "ibanSwift": {
                            "type": "string",
                            "required": true
                          },
                          "message": {
                            "type": "string",
                            "minLength": 5,
                            "maxLength": 100,
                            "required": true
                          }
                        }
										}, {
                        "properties": {
                          "fiSupplierNo": {
                            "type": "string",
                            "required": true
                          },
                          "ocrLineMessage": {
                            "type": "string",
                            "minLength": 16,
                            "maxLength": 157,
                            "required": true
                          }
                        }
										}],
                    "properties": {
                      "paymentTypeNumber": {
                        "type": "integer",
                        "minimum": 1,
                        "description": "The payment type number is a positive unique numerical identifier."
                      },
                      "self": {
                        "type": "string",
                        "format": "uri",
                        "description": "A unique link reference to the payment type item."
                      }
                    }
                  }
                }
              },
              "dueDate": {
                "type": "string",
                "format": "full-date",
                "pattern": "\\d{4}-\\d{2}-\\d{2}",
                "description": "The date the entry is due for payment. Format according to ISO-8601 (YYYY-MM-DD)."
              },
              "project": {
                "type": "object",
                "description": "The project the entry is connected to.",
                "properties": {
                  "projectNumber": {
                    "type": "integer",
                    "minimum": 1,
                    "description": "A unique identifier of the project."
                  },
                  "self": {
                    "type": "string",
                    "format": "uri",
                    "description": "A unique reference to the project resource."
                  }
                }
              },
              "quantity1": {
                "type": "number",
                "maxDecimal": 2,
                "description": "Requires dimension module."
              },
              "quantity2": {
                "type": "number",
                "maxDecimal": 2,
                "description": "Requires dimension module."
              },
              "unit1": {
                "type": "object",
                "description": "The first unit of measure applied to the entry. Requires dimension module.",
                "properties": {
                  "unitNumber": {
                    "type": "integer",
                    "description": "The unique identifier of the unit.",
                    "minimum": 0
                  },
                  "self": {
                    "type": "string",
                    "format": "uri",
                    "description": "A unique reference to the unit resource."
                  }
                }
              },
              "unit2": {
                "type": "object",
                "description": "The second unit of measure applied to the entry. Requires dimension module.",
                "properties": {
                  "unitNumber": {
                    "type": "integer",
                    "description": "The unique identifier of the unit.",
                    "minimum": 0
                  },
                  "self": {
                    "type": "string",
                    "format": "uri",
                    "description": "A unique reference to the unit resource."
                  }
                }
              }
            }
          }
        },
        "supplierPayments": {
          "type": "array",
          "description": "An array containing finance vouchers.",
          "items": {
            "type": "object",
            "description": "Supplier Payment entry.",
            "properties": {
              "text": {
                "type": "string",
                "maxLength": 250,
                "description": "Entry description."
              },
              "journal": {
                "type": "object",
                "description": "The journal the voucher belongs to.",
                "properties": {
                  "journalNumber": {
                    "type": "number",
                    "description": "Journal number that must be at least 1.",
                    "minimum": 1
                  },
                  "self": {
                    "type": "string",
                    "format": "uri",
                    "description": "A unique reference to the journal resource."
                  }
                }
              },
              "amount": {
                "type": "number",
                "maxDecimal": 2,
                "required": true
              },
              "contraAccount": {
                "type": "object",
                "description": "The account used for the funds. Either 'supplier' or 'contraAccount' is required.",
                "properties": {
                  "accountNumber": {
                    "type": "integer",
                    "minimum": 1,
                    "description": "The account number."
                  },
                  "self": {
                    "type": "string",
                    "format": "uri",
                    "description": "A unique reference to the account resource."
                  }
                }
              },
              "contraVatAccount": {
                "type": "object",
                "description": "The account for VAT.",
                "properties": {
                  "vatCode": {
                    "type": "string",
                    "maxLength": 5,
                    "description": "The unique identifier of the contra vat account."
                  },
                  "self": {
                    "type": "string",
                    "format": "uri",
                    "description": "A unique link reference to the contraVatAccount item."
                  }
                }
              },
              "currency": {
                "type": "object",
                "description": "The currency for the entry.",
                "properties": {
                  "code": {
                    "type": "string",
                    "pattern": "[a-zA-Z]{3}",
                    "description": "The ISO 4217 3-letter currency code of the entry."
                  },
                  "self": {
                    "type": "string",
                    "format": "uri",
                    "description": "A unique link reference to the currency item."
                  }
                }
              },
              "date": {
                "type": "string",
                "format": "full-date",
                "pattern": "\\d{4}-\\d{2}-\\d{2}",
                "required": true,
                "description": "Entry date. Format according to ISO-8601 (YYYY-MM-DD)."
              },
							"departmentalDistribution": {
								"type": "object",
								"description": "A departmental distribution defines which departments this entry is distributed between. This requires the departments module to be enabled.",
								"properties": {
									"departmentalDistributionNumber": {
										"type": "integer",
										"minimum": 1,
										"description": "A unique identifier of the departmental distribution."
									},
									"distributionType": {
										"type": "string",
										"description": "Type of the distribution"
									},
									"self": {
										"type": "string",
										"format": "uri",
										"description": "A unique reference to the departmental distribution resource."
									}
								}
							},
              "employee": {
                "type": "object",
                "description": "Employee that this entry is related to. Requires Project module",
                "properties": {
                  "employeeNumber": {
                    "type": "integer",
                    "minimum": 1,
                    "description": "A unique numerical identifier with a maximum of 9 digits."
                  },
                  "self": {
                    "type": "string",
                    "format": "uri",
                    "description": "A unique link reference to the employee item."
                  }
                }
              },
              "exchangeRate": {
                "type": "number",
                "maxDecimals": 6,
                "description": "The exchange rate between the base currency and the invoice currency."
              },
              "entryType": {
								"enum": ["supplierPayment"],
                "description": "Type of the journal entry. This is automatically set to supplierPayment."
              },
              "voucher": {
                "type": "object",
                "description": "Voucher that the entry belongs to.",
                "properties": {
                  "voucherNumber": {
                    "type": "number",
                    "minimum": 1,
                    "maximum": 999999999,
                    "description": "Journal voucher number must be between 1-999999999."
                  },
                  "self": {
                    "type": "string",
                    "format": "uri",
                    "description": "A unique link reference to the voucher item."
                  }
                }
              },
              "contraVatAmount": {
                "type": "number",
                "maxDecimal": 2,
                "description": "The amount of VAT on the entry on the contra account."
              },
              "contraVatAmountInBaseCurrency": {
                "type": "number",
                "maxDecimal": 2,
                "description": "The amount of VAT on the entry on the contra account in base currency."
              },
              "amountBaseCurrency": {
                "type": "number",
                "maxDecimal": 2,
                "description": "The amount in base currency."
              },
              "remainder": {
                "type": "number",
                "maxDecimal": 2,
                "readonly": true,
                "description": "Remaining amount to be paid."
              },
              "remainderInDefaultCurrency": {
                "type": "number",
                "maxDecimal": 2,
                "readonly": true,
                "description": "Remaining amount to be paid in default currency."
              },
              "supplier": {
                "type": "object",
                "description": "The supplier is the vendor from whom you buy your goods. Either 'supplier' or 'contraAccount' is required.",
                "properties": {
                  "supplierNumber": {
                    "type": "integer",
                    "description": "The supplier number is a positive unique numerical identifier with a maximum of 9 digits.",
                    "maximum": 999999999,
                    "minimum": 1
                  },
                  "self": {
                    "type": "string",
                    "format": "uri",
                    "description": "A unique self reference of the supplier."
                  }
                }
              },
              "supplierInvoiceNumber": {
                "type": "string",
                "maxLength": 30,
                "description": "The unique identifier of the supplier invoice gotten from the supplier."
              }
            }
          }
        },
        "manualCustomerInvoices": {
          "type": "array",
          "description": "An array containing finance vouchers.",
          "items": {
            "type": "object",
            "description": "Manual Customer Invoice entry.",
            "properties": {
              "text": {
                "type": "string",
                "maxLength": 250,
                "description": "Entry description."
              },
              "journal": {
                "type": "object",
                "description": "The journal the voucher belongs to.",
                "properties": {
                  "journalNumber": {
                    "type": "number",
                    "description": "Journal number that must be at least 1.",
                    "minimum": 1
                  },
                  "self": {
                    "type": "string",
                    "format": "uri",
                    "description": "A unique reference to the journal resource."
                  }
                }
              },
              "amount": {
                "type": "number",
                "maxDecimal": 2,
                "required": true
              },
              "contraAccount": {
                "type": "object",
                "description": "The account used for the funds. Either 'customer' or 'contraAccount' is required.",
                "properties": {
                  "accountNumber": {
                    "type": "integer",
                    "minimum": 1,
                    "description": "The account number."
                  },
                  "self": {
                    "type": "string",
                    "format": "uri",
                    "description": "A unique reference to the account resource."
                  }
                }
              },
              "contraVatAccount": {
                "type": "object",
                "description": "The account for VAT.",
                "properties": {
                  "vatCode": {
                    "type": "string",
                    "maxLength": 5,
                    "description": "The unique identifier of the contra vat account."
                  },
                  "self": {
                    "type": "string",
                    "format": "uri",
                    "description": "A unique link reference to the contraVatAccount item."
                  }
                }
              },
              "currency": {
                "type": "object",
                "description": "The currency for the entry.",
                "properties": {
                  "code": {
                    "type": "string",
                    "pattern": "[a-zA-Z]{3}",
                    "description": "The ISO 4217 3-letter currency code of the entry."
                  },
                  "self": {
                    "type": "string",
                    "format": "uri",
                    "description": "A unique link reference to the currency item."
                  }
                }
              },
              "date": {
                "type": "string",
                "format": "full-date",
                "pattern": "\\d{4}-\\d{2}-\\d{2}",
                "required": true,
                "description": "Entry date. Format according to ISO-8601 (YYYY-MM-DD)."
              },
							"departmentalDistribution": {
								"type": "object",
								"description": "A departmental distribution defines which departments this entry is distributed between. This requires the departments module to be enabled.",
								"properties": {
									"departmentalDistributionNumber": {
										"type": "integer",
										"minimum": 1,
										"description": "A unique identifier of the departmental distribution."
									},
									"distributionType": {
										"type": "string",
										"description": "Type of the distribution"
									},
									"self": {
										"type": "string",
										"format": "uri",
										"description": "A unique reference to the departmental distribution resource."
									}
								}
							},
              "employee": {
                "type": "object",
                "description": "Employee that this entry is related to. Requires Project module",
                "properties": {
                  "employeeNumber": {
                    "type": "integer",
                    "minimum": 1,
                    "description": "A unique numerical identifier with a maximum of 9 digits."
                  },
                  "self": {
                    "type": "string",
                    "format": "uri",
                    "description": "A unique link reference to the employee item."
                  }
                }
              },
              "exchangeRate": {
                "type": "number",
                "maxDecimals": 6,
                "description": "The exchange rate between the base currency and the invoice currency."
              },
              "entryType": {
								"enum": ["manualCustomerInvoice"],
                "description": "Type of the journal entry. This is automatically set to manualCustomerInvoice."
              },
              "voucher": {
                "type": "object",
                "description": "Voucher that the entry belongs to.",
                "properties": {
                  "voucherNumber": {
                    "type": "number",
                    "minimum": 1,
                    "maximum": 999999999,
                    "description": "Journal voucher number must be between 1-999999999."
                  },
                  "self": {
                    "type": "string",
                    "format": "uri",
                    "description": "A unique link reference to the voucher item."
                  }
                }
              },
              "contraVatAmount": {
                "type": "number",
                "maxDecimal": 2,
                "description": "The amount of VAT on the entry on the contra account."
              },
              "contraVatAmountInBaseCurrency": {
                "type": "number",
                "maxDecimal": 2,
                "description": "The amount of VAT on the entry on the contra account in base currency."
              },
              "amountBaseCurrency": {
                "type": "number",
                "maxDecimal": 2,
                "description": "The amount in base currency."
              },
              "remainder": {
                "type": "number",
                "maxDecimal": 2,
                "readonly": true,
                "description": "Remaining amount to be paid."
              },
              "remainderInDefaultCurrency": {
                "type": "number",
                "maxDecimal": 2,
                "readonly": true,
                "description": "Remaining amount to be paid in default currency."
              },
              "customer": {
                "type": "object",
                "description": "The customer this entry is based on. Either 'customer' or 'contraAccount' is required.",
                "properties": {
                  "customerNumber": {
                    "type": "integer",
                    "maximum": 999999999,
                    "minimum": 1,
                    "description": "The customer number is a positive unique numerical identifier with a maximum of 9 digits."
                  },
                  "self": {
                    "type": "string",
                    "format": "uri",
                    "description": "A unique reference to the customer resource."
                  }
                }
              },
              "customerInvoice": {
                "type": "integer",
                "minimum": 1,
                "maximum": 999999999,
                "description": "Customer invoice number."
              },
              "dueDate": {
                "type": "string",
                "format": "full-date",
                "pattern": "\\d{4}-\\d{2}-\\d{2}",
                "description": "The date the entry is due for payment. Format according to ISO-8601 (YYYY-MM-DD)."
              }
            }
          }
        }
      }
    }
  }
}


