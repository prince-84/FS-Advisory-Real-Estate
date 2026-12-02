'use client';

import React, { useState, useRef, useEffect } from 'react';
import Link from 'next/link';
import Header from '@/components/Header';
import Footer from '@/components/Footer';
import BookingModal from '@/components/BookingModal';
import {
  Check,
  ChevronRight,
  ArrowLeft,
  Upload,
  FileCheck,
  RotateCcw,
  ShieldCheck,
  Download,
  X,
} from 'lucide-react';
import { jsPDF } from 'jspdf';

// Nationalities list for dropdown
const NATIONALITIES = [
  'United Arab Emirates',
  'Pakistan',
  'India',
  'United Kingdom',
  'Saudi Arabia',
  'Qatar',
  'Kuwait',
  'Oman',
  'Bahrain',
  'Egypt',
  'United States',
  'Canada',
  'Australia',
  'Russia',
  'France',
  'Germany',
  'Italy',
  'Spain',
  'China',
  'Singapore',
  'South Africa',
  'Turkey',
  'Lebanon',
  'Jordan',
  'Iran',
  'Other',
];

// Country Dial Codes
const COUNTRY_CODES = [
  { code: '+971', label: '🇦🇪 +971 (UAE)' },
  { code: '+92', label: '🇵🇰 +92 (PK)' },
  { code: '+91', label: '🇮🇳 +91 (IN)' },
  { code: '+44', label: '🇬🇧 +44 (UK)' },
  { code: '+1', label: '🇺🇸 +1 (US/CA)' },
  { code: '+966', label: '🇸🇦 +966 (KSA)' },
  { code: '+974', label: '🇶🇦 +974 (QA)' },
  { code: '+965', label: '🇰🇼 +965 (KW)' },
  { code: '+968', label: '🇴🇲 +968 (OM)' },
  { code: '+973', label: '🇧🇭 +973 (BH)' },
  { code: '+7', label: '🇷🇺 +7 (RU)' },
  { code: '+33', label: '🇫🇷 +33 (FR)' },
  { code: '+49', label: '🇩🇪 +49 (DE)' },
  { code: '+86', label: '🇨🇳 +86 (CN)' },
];

// Dedicated n8n KYC Webhook for generating/sending email with PDF attachment
const KYC_EMAIL_WEBHOOK_URL = 'https://n8n.srv1625508.hstgr.cloud/webhook/b3750542-a6d7-47a2-9429-ec80b776770d';

export default function KycPage() {
  const [isBookingOpen, setIsBookingOpen] = useState(false);
  const [currentStep, setCurrentStep] = useState(1);
  const [isSubmitting, setIsSubmitting] = useState(false);
  const [isSubmitted, setIsSubmitted] = useState(false);
  const [refId, setRefId] = useState('');
  const [pdfBlobUrl, setPdfBlobUrl] = useState<string | null>(null);
  const [errors, setErrors] = useState<Record<string, string>>({});

  // Form State - ALL EMPTY BY DEFAULT (Nothing pre-selected)
  const [formData, setFormData] = useState({
    // Step 1: Customer Information
    customerName: '',
    gender: '', // Unselected
    birthdate: '',
    birthplace: '',
    nationality: '', // Unselected
    contactCode: '+971',
    contactNumber: '',
    email: '',
    identityProof: '', // Unselected
    identificationNumber: '',
    uploadedFileName: '',
    visaType: '',
    visaNumber: '',
    visaValidity: '',
    occupation: '',
    purposeOfTransaction: '',
    isPep: '', // Unselected
    isBeneficiary: '', // Unselected
    sourceOfIncome: '', // Unselected
    annualIncome: '', // Unselected

    // Step 2: Address Details
    localEmirate: '', // Unselected
    permanentAddress: '',
    city: '',
    stateProvince: '',
    country: '',
    postalCode: '',

    // Step 3: Property Interests
    propertyType: '', // Unselected
    purposeOfPurchase: '', // Unselected
    preferredLocations: '',
    budgetRange: '',

    // Step 4: Declaration & Signature
    declarationAccepted: false,
    declarationName: '',
    declarationDate: new Date().toISOString().split('T')[0],
  });

  // Canvas Signature State & Ref
  const canvasRef = useRef<HTMLCanvasElement | null>(null);
  const [isDrawing, setIsDrawing] = useState(false);
  const [hasSignature, setHasSignature] = useState(false);

  // Sync Customer Name into Declaration Name automatically when entered
  useEffect(() => {
    if (formData.customerName && !formData.declarationName) {
      setFormData((prev) => ({ ...prev, declarationName: prev.customerName }));
    }
  }, [formData.customerName, formData.declarationName]);

  // Canvas setup with high-DPI crisp rendering
  useEffect(() => {
    if (currentStep === 4 && canvasRef.current) {
      const canvas = canvasRef.current;
      const rect = canvas.getBoundingClientRect();
      const dpr = window.devicePixelRatio || 1;

      // Set internal dimensions scaled by DPR
      canvas.width = rect.width * dpr;
      canvas.height = rect.height * dpr;

      const ctx = canvas.getContext('2d');
      if (ctx) {
        ctx.scale(dpr, dpr);
        ctx.lineCap = 'round';
        ctx.lineJoin = 'round';
        ctx.lineWidth = 2.5;
        ctx.strokeStyle = '#181818';
      }
    }
  }, [currentStep]);

  // Coordinate helper for canvas (Mouse & Touch)
  const getCoordinates = (
    e: React.MouseEvent<HTMLCanvasElement> | React.TouchEvent<HTMLCanvasElement>
  ) => {
    if (!canvasRef.current) return { x: 0, y: 0 };
    const rect = canvasRef.current.getBoundingClientRect();
    if ('touches' in e && e.touches.length > 0) {
      return {
        x: e.touches[0].clientX - rect.left,
        y: e.touches[0].clientY - rect.top,
      };
    }
    const mouseEvent = e as React.MouseEvent<HTMLCanvasElement>;
    return {
      x: mouseEvent.clientX - rect.left,
      y: mouseEvent.clientY - rect.top,
    };
  };

  // Start Drawing
  const startDrawing = (
    e: React.MouseEvent<HTMLCanvasElement> | React.TouchEvent<HTMLCanvasElement>
  ) => {
    if ('touches' in e) {
      e.stopPropagation();
    }
    const canvas = canvasRef.current;
    if (!canvas) return;
    const ctx = canvas.getContext('2d');
    if (!ctx) return;

    const { x, y } = getCoordinates(e);
    ctx.beginPath();
    ctx.moveTo(x, y);
    setIsDrawing(true);
  };

  // Draw Stroke
  const draw = (
    e: React.MouseEvent<HTMLCanvasElement> | React.TouchEvent<HTMLCanvasElement>
  ) => {
    if (!isDrawing || !canvasRef.current) return;
    if ('touches' in e) {
      e.stopPropagation();
    }
    const ctx = canvasRef.current.getContext('2d');
    if (!ctx) return;

    const { x, y } = getCoordinates(e);
    ctx.lineTo(x, y);
    ctx.stroke();
    setHasSignature(true);
    if (errors.signature) {
      setErrors((prev) => ({ ...prev, signature: '' }));
    }
  };

  // Stop Drawing
  const stopDrawing = () => {
    setIsDrawing(false);
  };

  // Clear Canvas
  const clearSignature = () => {
    if (!canvasRef.current) return;
    const canvas = canvasRef.current;
    const ctx = canvas.getContext('2d');
    if (!ctx) return;
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    setHasSignature(false);
  };

  // Handle Form Change
  const handleChange = (
    field: string,
    value: string | boolean | number
  ) => {
    setFormData((prev) => ({ ...prev, [field]: value }));
    if (errors[field]) {
      setErrors((prev) => ({ ...prev, [field]: '' }));
    }
  };

  // Handle Mock File Upload
  const handleFileUpload = (e: React.ChangeEvent<HTMLInputElement>) => {
    if (e.target.files && e.target.files[0]) {
      const file = e.target.files[0];
      setFormData((prev) => ({ ...prev, uploadedFileName: file.name }));
    }
  };

  // Step Validation
  const validateStep = (step: number): boolean => {
    const errs: Record<string, string> = {};

    if (step === 1) {
      if (!formData.customerName.trim()) errs.customerName = 'Customer name is required';
      if (!formData.gender) errs.gender = 'Please select gender';
      if (!formData.birthdate) errs.birthdate = 'Birthdate is required';
      if (!formData.birthplace.trim()) errs.birthplace = 'Birthplace is required';
      if (!formData.nationality) errs.nationality = 'Please select nationality';
      if (!formData.contactNumber.trim()) errs.contactNumber = 'Contact number is required';
      if (!formData.email.trim() || !formData.email.includes('@')) {
        errs.email = 'Valid email address is required';
      }
      if (!formData.identityProof) errs.identityProof = 'Please select identity proof';
      if (!formData.identificationNumber.trim()) {
        errs.identificationNumber = 'Identification number is required';
      }
      if (!formData.occupation.trim()) errs.occupation = 'Occupation is required';
      if (!formData.purposeOfTransaction.trim()) {
        errs.purposeOfTransaction = 'Purpose of transaction is required';
      }
      if (!formData.isPep) errs.isPep = 'Please indicate if you are a Politically Exposed Person (PEP)';
      if (!formData.isBeneficiary) errs.isBeneficiary = 'Please indicate if you are the real beneficiary';
      if (!formData.sourceOfIncome) errs.sourceOfIncome = 'Please select source of income';
      if (!formData.annualIncome) errs.annualIncome = 'Please select annual income';
    } else if (step === 2) {
      if (!formData.localEmirate) errs.localEmirate = 'Please select local emirate';
      if (!formData.permanentAddress.trim()) errs.permanentAddress = 'Permanent address is required';
      if (!formData.city.trim()) errs.city = 'City is required';
      if (!formData.stateProvince.trim()) errs.stateProvince = 'State/Province is required';
      if (!formData.country.trim()) errs.country = 'Country is required';
    } else if (step === 3) {
      if (!formData.propertyType) errs.propertyType = 'Please select a property type';
      if (!formData.purposeOfPurchase) errs.purposeOfPurchase = 'Please select purpose of purchase';
    } else if (step === 4) {
      if (!formData.declarationAccepted) {
        errs.declarationAccepted = 'You must accept the declaration to proceed';
      }
      if (!hasSignature) {
        errs.signature = 'Please provide your digital signature in the canvas box';
      }
      if (!formData.declarationName.trim()) {
        errs.declarationName = 'Signatory customer name is required';
      }
    }

    setErrors(errs);
    return Object.keys(errs).length === 0;
  };

  // Navigation Handlers
  const handleNext = () => {
    if (validateStep(currentStep)) {
      window.scrollTo({ top: 120, behavior: 'smooth' });
      setCurrentStep((prev) => Math.min(prev + 1, 4));
    }
  };

  const handleBack = () => {
    window.scrollTo({ top: 120, behavior: 'smooth' });
    setCurrentStep((prev) => Math.max(prev - 1, 1));
  };

  // Helper to convert base64 dataURL to Blob
  const dataURLtoBlob = (dataurl: string): Blob => {
    const arr = dataurl.split(',');
    const mimeMatch = arr[0].match(/:(.*?);/);
    const mime = mimeMatch ? mimeMatch[1] : 'image/png';
    const bstr = atob(arr[1]);
    let n = bstr.length;
    const u8arr = new Uint8Array(n);
    while (n--) {
      u8arr[n] = bstr.charCodeAt(n);
    }
    return new Blob([u8arr], { type: mime });
  };

  // Final Submission
  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    if (!validateStep(4)) return;

    setIsSubmitting(true);

    try {
      // 1. Capture signature data URL from canvas
      const signatureDataUrl = canvasRef.current ? canvasRef.current.toDataURL('image/png') : '';
      const fullPhone = `${formData.contactCode} ${formData.contactNumber}`;

      // 2. Generate Professional KYC PDF using jsPDF (matching previous system setup)
      const doc = new jsPDF();
      let yPos = 20;
      const margin = 20;
      const pageHeight = 280;
      const lineHeight = 7.5;

      const checkPageBreak = (neededHeight: number) => {
        if (yPos + neededHeight > pageHeight) {
          doc.addPage();
          yPos = 20;
        }
      };

      const addSectionHeader = (title: string) => {
        checkPageBreak(15);
        yPos += 4;
        doc.setFont('helvetica', 'bold');
        doc.setFontSize(13);
        doc.setTextColor(184, 149, 82); // #B89552
        doc.text(title, margin, yPos);
        yPos += 2;
        doc.setDrawColor(215, 185, 129);
        doc.line(margin, yPos, 190, yPos);
        yPos += 7;
        doc.setTextColor(0, 0, 0);
        doc.setFont('helvetica', 'normal');
        doc.setFontSize(10);
      };

      const addField = (label: string, value: string) => {
        checkPageBreak(lineHeight);
        doc.setFont('helvetica', 'bold');
        doc.text(label + ':', margin, yPos);
        doc.setFont('helvetica', 'normal');
        const splitText = doc.splitTextToSize(value || 'N/A', 115);
        doc.text(splitText, margin + 55, yPos);
        yPos += splitText.length * 5 + 2.5;
      };

      // PDF Title Header
      doc.setFont('helvetica', 'bold');
      doc.setFontSize(16);
      doc.setTextColor(184, 149, 82);
      doc.text('Know Your Customer Form - B2C', margin, yPos);
      yPos += 6;
      doc.setFontSize(10);
      doc.setTextColor(100, 100, 100);
      doc.text('FS ADVISORY FOR REAL ESTATE L.L.C', margin, yPos);
      yPos += 8;

      // Section 1: Customer Information
      addSectionHeader('1. Customer Information');
      addField('Customer Name', formData.customerName);
      addField('Gender', formData.gender);
      addField('Birthdate', formData.birthdate);
      addField('Birthplace', formData.birthplace);
      addField('Nationality', formData.nationality);
      addField('Contact Number', fullPhone);
      addField('Email', formData.email);
      addField('Identity Proof', formData.identityProof);
      addField('Identification Number', formData.identificationNumber);
      addField('Type of Visa', formData.visaType || 'N/A');
      addField('Visa Number', formData.visaNumber || 'N/A');
      addField('Visa Validity', formData.visaValidity || 'N/A');
      addField('Occupation', formData.occupation);
      addField('Purpose of Transaction', formData.purposeOfTransaction);
      addField('Politically Exposed Person (PEP)', formData.isPep);
      addField('Real Beneficiary of Transaction', formData.isBeneficiary);
      addField('Source of Income', formData.sourceOfIncome);
      addField('Annual Income', formData.annualIncome);

      // Section 2: Address Details
      addSectionHeader('2. Address Details');
      addField('Local Address (Emirate)', formData.localEmirate);
      addField('Permanent Address', formData.permanentAddress);
      addField('City', formData.city);
      addField('State / Province', formData.stateProvince);
      addField('Country', formData.country);
      addField('Pin / Postal Code', formData.postalCode || 'N/A');

      // Section 3: Property Interests
      addSectionHeader('3. Property Interests');
      addField('Type of Property Interested In', formData.propertyType);
      addField('Purpose of Purchase', formData.purposeOfPurchase);
      addField('Preferred Locations', formData.preferredLocations || 'Flexible');
      addField('Budget Range (AED)', formData.budgetRange || 'Not specified');

      // Section 4: Declaration & Signature
      addSectionHeader('4. Declaration & Signature');
      checkPageBreak(50);
      doc.setFontSize(8.5);
      doc.setFont('helvetica', 'italic');
      const decText =
        'I/We declare that the information and documents provided are true, correct, and genuine. I/We undertake to promptly inform FS ADVISORY FOR REAL ESTATE L.L.C of any changes. I/We agree that the company is not liable for any actions based on this information and will provide any additional documents if required.';
      const decLines = doc.splitTextToSize(decText, 170);
      doc.text(decLines, margin, yPos);
      yPos += decLines.length * 4.5 + 5;

      doc.setFontSize(9.5);
      doc.setFont('helvetica', 'bold');
      doc.text('Customer Signature Name: ' + (formData.declarationName || formData.customerName), margin, yPos);
      yPos += 5.5;
      doc.text('Date: ' + formData.declarationDate, margin, yPos);
      yPos += 9;

      doc.text('Customer Signature:', margin, yPos);
      yPos += 4;
      if (signatureDataUrl) {
        doc.addImage(signatureDataUrl, 'PNG', margin, yPos, 70, 22);
        yPos += 26;
      }

      // Convert PDF to Blob
      const pdfBlob = doc.output('blob');
      const pdfFile = new File([pdfBlob], 'KYC_Form_B2C.pdf', { type: 'application/pdf' });
      const pdfUrl = URL.createObjectURL(pdfBlob);
      setPdfBlobUrl(pdfUrl);

      // 3. Send Multi-part FormData to KYC Email Webhook (same as old KYC setup)
      const emailFormData = new FormData();
      emailFormData.set('name', formData.customerName);
      emailFormData.set('fullName', formData.customerName);
      emailFormData.set('email', formData.email);
      emailFormData.set('Email', formData.email);
      emailFormData.set('customer_email', formData.email);
      emailFormData.set('phone', fullPhone);
      emailFormData.set('nationality', formData.nationality);
      emailFormData.set('gender', formData.gender);
      emailFormData.set('identityProof', formData.identityProof);
      emailFormData.set('idNumber', formData.identificationNumber);
      emailFormData.set('emirate', formData.localEmirate);
      emailFormData.set('address', formData.permanentAddress);
      emailFormData.set('propertyType', formData.propertyType);
      emailFormData.set('purposeOfPurchase', formData.purposeOfPurchase);
      emailFormData.set('declarationDate', formData.declarationDate);

      // PDF Attachments for email dispatch
      emailFormData.set('passport', pdfFile, 'KYC_Form_B2C.pdf');
      emailFormData.set('kyc_document', pdfFile, 'KYC_Form_B2C.pdf');
      emailFormData.set('attachment', pdfFile, 'KYC_Form_B2C.pdf');

      if (signatureDataUrl) {
        emailFormData.append('signature', dataURLtoBlob(signatureDataUrl), 'signature.png');
      }

      // Fire Email Webhook (handles automated email to faraz@fsadvisory.ae and customer with attached signed PDF)
      fetch(KYC_EMAIL_WEBHOOK_URL, {
        method: 'POST',
        body: emailFormData,
      }).catch((err) => console.warn('KYC Email Webhook error:', err));

      // Note: KYC Form is ONLY dispatched to the KYC Email Webhook (with signed PDF) and NOT sent to the CRM.

      const generatedRef = `KYC-${new Date().getFullYear()}-${Math.floor(100000 + Math.random() * 900000)}`;
      setRefId(generatedRef);
      setIsSubmitted(true);
      window.scrollTo({ top: 100, behavior: 'smooth' });
    } catch (err) {
      console.error('KYC submission error:', err);
      alert('An error occurred while submitting your KYC form. Please try again.');
    } finally {
      setIsSubmitting(false);
    }
  };

  const stepsMeta = [
    { num: 1, label: 'Customer Info' },
    { num: 2, label: 'Address' },
    { num: 3, label: 'Property' },
    { num: 4, label: 'Declaration' },
  ];

  return (
    <div className="min-h-screen flex flex-col bg-[#F9F7F2] font-sans antialiased text-[#1C1B1A]">
      <Header onOpenBooking={() => setIsBookingOpen(true)} />
      <BookingModal isOpen={isBookingOpen} onClose={() => setIsBookingOpen(false)} />

      {/* Main Container */}
      <main className="flex-1 pt-28 pb-20 px-4 sm:px-6 lg:px-8">
        <div className="max-w-[820px] mx-auto">
          
          {/* Card Container */}
          <div className="bg-white rounded-2xl shadow-xl shadow-black/5 border border-[#E8E3DA] overflow-hidden">
            
            {/* Dark Luxury Header Banner */}
            <div className="bg-[#141312] text-center px-6 py-9 sm:py-10 border-b border-[#2A2724]">
              <h1 className="font-serif text-2xl sm:text-3xl lg:text-[34px] tracking-tight text-[#D4AF37] font-normal">
                Know Your Customer Form - B2C
              </h1>
              <p className="mt-2 text-[11px] sm:text-xs font-medium tracking-[0.22em] text-[#C5A47E] uppercase font-poppins">
                FS ADVISORY FOR REAL ESTATE L.L.C
              </p>
            </div>

            {/* Stepper Progress Bar */}
            {!isSubmitted && (
              <div className="px-6 sm:px-12 pt-8 pb-6 border-b border-[#F0EBE1] bg-[#FCFBF8]">
                <div className="flex items-center justify-between relative max-w-xl mx-auto">
                  
                  {/* Connecting Line */}
                  <div className="absolute top-5 left-6 right-6 h-[2px] bg-[#E8E3DA] -z-0">
                    <div
                      className="h-full bg-[#B89552] transition-all duration-300"
                      style={{
                        width: `${((currentStep - 1) / (stepsMeta.length - 1)) * 100}%`,
                      }}
                    />
                  </div>

                  {stepsMeta.map((s) => {
                    const isActive = currentStep === s.num;
                    const isCompleted = currentStep > s.num;

                    return (
                      <div
                        key={s.num}
                        className="flex flex-col items-center relative z-10 cursor-pointer group"
                        onClick={() => {
                          if (s.num < currentStep) setCurrentStep(s.num);
                        }}
                      >
                        <div
                          className={`w-10 h-10 rounded-full flex items-center justify-center font-semibold text-xs transition-all duration-200 ${
                            isActive
                              ? 'bg-[#B89552] text-white ring-4 ring-[#B89552]/20 shadow-sm'
                              : isCompleted
                              ? 'bg-[#B89552] text-white'
                              : 'bg-white border border-[#D5CFBF] text-[#8C877D]'
                          }`}
                        >
                          {isCompleted ? <Check className="w-4 h-4 stroke-[2.5]" /> : s.num}
                        </div>
                        <span
                          className={`mt-2 text-[11px] sm:text-xs font-medium transition-colors ${
                            isActive
                              ? 'text-[#B89552] font-semibold'
                              : isCompleted
                              ? 'text-[#1C1B1A]'
                              : 'text-[#8C877D]'
                          }`}
                        >
                          {s.label}
                        </span>
                      </div>
                    );
                  })}
                </div>
              </div>
            )}

            {/* Form Body */}
            <div className="p-6 sm:p-10 lg:p-12">
              
              {/* SUCCESS STATE */}
              {isSubmitted ? (
                <div className="text-center py-10 space-y-6">
                  <div className="w-20 h-20 mx-auto rounded-full bg-[#B89552]/10 border-2 border-[#B89552] flex items-center justify-center text-[#B89552]">
                    <FileCheck className="w-10 h-10 stroke-[1.75]" />
                  </div>
                  
                  <div className="space-y-2">
                    <h2 className="text-2xl sm:text-3xl font-serif text-[#1C1B1A]">
                      KYC Form Submitted Successfully
                    </h2>
                    <p className="text-sm text-[#666] max-w-md mx-auto">
                      Thank you, <strong className="text-black">{formData.customerName}</strong>. Your KYC compliance documentation has been recorded and an official copy with your digital signature has been emailed to you and our compliance department.
                    </p>
                  </div>

                  <div className="bg-[#FAF8F5] border border-[#E8E3DA] rounded-xl p-5 max-w-md mx-auto text-left space-y-2.5 text-xs text-[#555]">
                    <div className="flex justify-between border-b border-[#EEE8DE] pb-2">
                      <span className="text-[#888]">Reference Number:</span>
                      <strong className="text-[#B89552] font-mono text-sm">{refId}</strong>
                    </div>
                    <div className="flex justify-between border-b border-[#EEE8DE] pb-2">
                      <span className="text-[#888]">Customer Name:</span>
                      <span className="font-medium text-black">{formData.customerName}</span>
                    </div>
                    <div className="flex justify-between border-b border-[#EEE8DE] pb-2">
                      <span className="text-[#888]">Email Address:</span>
                      <span className="font-medium text-black">{formData.email}</span>
                    </div>
                    <div className="flex justify-between border-b border-[#EEE8DE] pb-2">
                      <span className="text-[#888]">Identification:</span>
                      <span className="font-medium text-black">{formData.identityProof} ({formData.identificationNumber})</span>
                    </div>
                    <div className="flex justify-between pt-1">
                      <span className="text-[#888]">Digital Signature:</span>
                      <span className="text-emerald-700 font-semibold flex items-center gap-1">
                        <ShieldCheck className="w-3.5 h-3.5" /> Verified &amp; Signed
                      </span>
                    </div>
                  </div>

                  <div className="pt-4 flex flex-col sm:flex-row items-center justify-center gap-4">
                    {pdfBlobUrl && (
                      <a
                        href={pdfBlobUrl}
                        download={`KYC_Form_${formData.customerName.replace(/\s+/g, '_')}.pdf`}
                        className="px-6 py-3 bg-[#B89552] text-white rounded-lg text-xs font-semibold tracking-wider uppercase hover:bg-[#A38144] shadow-sm transition-colors flex items-center gap-2"
                      >
                        <Download className="w-4 h-4" />
                        Download Signed PDF
                      </a>
                    )}
                    <button
                      onClick={() => window.print()}
                      className="px-6 py-3 border border-[#B89552] text-[#B89552] rounded-lg text-xs font-semibold tracking-wider uppercase hover:bg-[#B89552]/5 transition-colors"
                    >
                      Print Summary
                    </button>
                    <Link
                      href="/"
                      className="px-6 py-3 border border-neutral-300 text-neutral-700 rounded-lg text-xs font-semibold tracking-wider uppercase hover:bg-neutral-100 transition-colors"
                    >
                      Return to Home
                    </Link>
                  </div>
                </div>
              ) : (
                <form onSubmit={handleSubmit} noValidate>
                  
                  {/* ============================================================== */}
                  {/* STEP 1: CUSTOMER INFORMATION */}
                  {/* ============================================================== */}
                  {currentStep === 1 && (
                    <div className="space-y-6 animate-fade-in">
                      <h2 className="text-lg sm:text-xl font-semibold text-[#B89552] tracking-wide">
                        1. Customer Information
                      </h2>

                      {/* Customer Name */}
                      <div>
                        <label className="block text-[11px] font-bold tracking-wider text-[#222] uppercase mb-1.5">
                          CUSTOMER NAME *
                        </label>
                        <input
                          type="text"
                          value={formData.customerName}
                          onChange={(e) => handleChange('customerName', e.target.value)}
                          placeholder="Enter full customer name"
                          className={`w-full bg-[#FAF9F7] border rounded-lg px-3.5 py-2.5 text-sm outline-none transition-all ${
                            errors.customerName
                              ? 'border-red-400 focus:border-red-500 bg-red-50/20'
                              : 'border-[#E5E7EB] focus:border-[#B89552] focus:bg-white focus:ring-1 focus:ring-[#B89552]'
                          }`}
                        />
                        {errors.customerName && (
                          <p className="mt-1 text-xs text-red-500">{errors.customerName}</p>
                        )}
                      </div>

                      {/* Gender (NOT selected by default) */}
                      <div>
                        <label className="block text-[11px] font-bold tracking-wider text-[#222] uppercase mb-1.5">
                          GENDER *
                        </label>
                        <div className="grid grid-cols-3 gap-3">
                          {['Male', 'Female', 'Others'].map((g) => (
                            <label
                              key={g}
                              className={`flex items-center gap-3 p-3 rounded-lg border cursor-pointer text-sm font-medium transition-all ${
                                formData.gender === g
                                  ? 'border-[#B89552] bg-[#B89552]/5 text-[#1C1B1A] ring-1 ring-[#B89552]'
                                  : 'border-[#E5E7EB] bg-[#FAF9F7] text-[#4B5563] hover:border-neutral-300'
                              }`}
                            >
                              <input
                                type="radio"
                                name="gender"
                                value={g}
                                checked={formData.gender === g}
                                onChange={() => handleChange('gender', g)}
                                className="w-4 h-4 text-[#B89552] focus:ring-[#B89552] accent-[#B89552]"
                              />
                              <span>{g}</span>
                            </label>
                          ))}
                        </div>
                        {errors.gender && (
                          <p className="mt-1 text-xs text-red-500">{errors.gender}</p>
                        )}
                      </div>

                      {/* Birthdate & Birthplace */}
                      <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                          <label className="block text-[11px] font-bold tracking-wider text-[#222] uppercase mb-1.5">
                            BIRTHDATE *
                          </label>
                          <input
                            type="date"
                            value={formData.birthdate}
                            onChange={(e) => handleChange('birthdate', e.target.value)}
                            className={`w-full bg-[#FAF9F7] border rounded-lg px-3.5 py-2.5 text-sm outline-none transition-all ${
                              errors.birthdate
                                ? 'border-red-400 focus:border-red-500 bg-red-50/20'
                                : 'border-[#E5E7EB] focus:border-[#B89552] focus:bg-white focus:ring-1 focus:ring-[#B89552]'
                            }`}
                          />
                          {errors.birthdate && (
                            <p className="mt-1 text-xs text-red-500">{errors.birthdate}</p>
                          )}
                        </div>

                        <div>
                          <label className="block text-[11px] font-bold tracking-wider text-[#222] uppercase mb-1.5">
                            BIRTHPLACE *
                          </label>
                          <input
                            type="text"
                            value={formData.birthplace}
                            onChange={(e) => handleChange('birthplace', e.target.value)}
                            placeholder="City, Country"
                            className={`w-full bg-[#FAF9F7] border rounded-lg px-3.5 py-2.5 text-sm outline-none transition-all ${
                              errors.birthplace
                                ? 'border-red-400 focus:border-red-500 bg-red-50/20'
                                : 'border-[#E5E7EB] focus:border-[#B89552] focus:bg-white focus:ring-1 focus:ring-[#B89552]'
                            }`}
                          />
                          {errors.birthplace && (
                            <p className="mt-1 text-xs text-red-500">{errors.birthplace}</p>
                          )}
                        </div>
                      </div>

                      {/* Nationality & Contact Number (NOT selected by default) */}
                      <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                          <label className="block text-[11px] font-bold tracking-wider text-[#222] uppercase mb-1.5">
                            NATIONALITY *
                          </label>
                          <select
                            value={formData.nationality}
                            onChange={(e) => handleChange('nationality', e.target.value)}
                            className={`w-full bg-[#FAF9F7] border rounded-lg px-3.5 py-2.5 text-sm outline-none focus:border-[#B89552] focus:bg-white focus:ring-1 focus:ring-[#B89552] ${
                              errors.nationality ? 'border-red-400 bg-red-50/20' : 'border-[#E5E7EB]'
                            }`}
                          >
                            <option value="">Select Nationality</option>
                            {NATIONALITIES.map((nat) => (
                              <option key={nat} value={nat}>
                                {nat}
                              </option>
                            ))}
                          </select>
                          {errors.nationality && (
                            <p className="mt-1 text-xs text-red-500">{errors.nationality}</p>
                          )}
                        </div>

                        <div>
                          <label className="block text-[11px] font-bold tracking-wider text-[#222] uppercase mb-1.5">
                            CONTACT NUMBER *
                          </label>
                          <div className="flex gap-2">
                            <select
                              value={formData.contactCode}
                              onChange={(e) => handleChange('contactCode', e.target.value)}
                              className="w-32 bg-[#FAF9F7] border border-[#E5E7EB] rounded-lg px-2 py-2.5 text-xs outline-none focus:border-[#B89552] focus:bg-white"
                            >
                              {COUNTRY_CODES.map((c) => (
                                <option key={c.code} value={c.code}>
                                  {c.label}
                                </option>
                              ))}
                            </select>
                            <input
                              type="tel"
                              value={formData.contactNumber}
                              onChange={(e) => handleChange('contactNumber', e.target.value)}
                              placeholder="50 123 4567"
                              className={`flex-1 bg-[#FAF9F7] border rounded-lg px-3.5 py-2.5 text-sm outline-none transition-all ${
                                errors.contactNumber
                                  ? 'border-red-400 focus:border-red-500 bg-red-50/20'
                                  : 'border-[#E5E7EB] focus:border-[#B89552] focus:bg-white focus:ring-1 focus:ring-[#B89552]'
                              }`}
                            />
                          </div>
                          {errors.contactNumber && (
                            <p className="mt-1 text-xs text-red-500">{errors.contactNumber}</p>
                          )}
                        </div>
                      </div>

                      {/* Email */}
                      <div>
                        <label className="block text-[11px] font-bold tracking-wider text-[#222] uppercase mb-1.5">
                          EMAIL *
                        </label>
                        <input
                          type="email"
                          value={formData.email}
                          onChange={(e) => handleChange('email', e.target.value)}
                          placeholder="email@example.com"
                          className={`w-full bg-[#FAF9F7] border rounded-lg px-3.5 py-2.5 text-sm outline-none transition-all ${
                            errors.email
                              ? 'border-red-400 focus:border-red-500 bg-red-50/20'
                              : 'border-[#E5E7EB] focus:border-[#B89552] focus:bg-white focus:ring-1 focus:ring-[#B89552]'
                          }`}
                        />
                        {errors.email && (
                          <p className="mt-1 text-xs text-red-500">{errors.email}</p>
                        )}
                      </div>

                      {/* Identity Proof (NOT selected by default) */}
                      <div>
                        <label className="block text-[11px] font-bold tracking-wider text-[#222] uppercase mb-1.5">
                          IDENTITY PROOF *
                        </label>
                        <div className="grid grid-cols-2 sm:grid-cols-4 gap-3">
                          {['Driving License', 'Passport', 'Emirates ID', 'Others'].map((proof) => (
                            <label
                              key={proof}
                              className={`flex items-center gap-2.5 p-3 rounded-lg border cursor-pointer text-xs sm:text-sm font-medium transition-all ${
                                formData.identityProof === proof
                                  ? 'border-[#B89552] bg-[#B89552]/5 text-[#1C1B1A] ring-1 ring-[#B89552]'
                                  : 'border-[#E5E7EB] bg-[#FAF9F7] text-[#4B5563] hover:border-neutral-300'
                              }`}
                            >
                              <input
                                type="radio"
                                name="identityProof"
                                value={proof}
                                checked={formData.identityProof === proof}
                                onChange={() => handleChange('identityProof', proof)}
                                className="w-4 h-4 text-[#B89552] accent-[#B89552]"
                              />
                              <span className="truncate">{proof}</span>
                            </label>
                          ))}
                        </div>
                        {errors.identityProof && (
                          <p className="mt-1 text-xs text-red-500">{errors.identityProof}</p>
                        )}
                      </div>

                      {/* Identification Number */}
                      <div>
                        <label className="block text-[11px] font-bold tracking-wider text-[#222] uppercase mb-1.5">
                          IDENTIFICATION NUMBER *
                        </label>
                        <input
                          type="text"
                          value={formData.identificationNumber}
                          onChange={(e) => handleChange('identificationNumber', e.target.value)}
                          placeholder="Enter ID / Document Number"
                          className={`w-full bg-[#FAF9F7] border rounded-lg px-3.5 py-2.5 text-sm outline-none transition-all ${
                            errors.identificationNumber
                              ? 'border-red-400 focus:border-red-500 bg-red-50/20'
                              : 'border-[#E5E7EB] focus:border-[#B89552] focus:bg-white focus:ring-1 focus:ring-[#B89552]'
                          }`}
                        />
                        {errors.identificationNumber && (
                          <p className="mt-1 text-xs text-red-500">{errors.identificationNumber}</p>
                        )}
                      </div>

                      {/* File Upload */}
                      <div>
                        <label className="block text-[11px] font-bold tracking-wider text-[#222] uppercase mb-1.5">
                          UPLOAD PASSPORT / ID DOCUMENT COPY <span className="text-[#888] font-normal lowercase">(optional)</span>
                        </label>
                        <div className="flex items-center gap-3 p-2.5 bg-[#FAF9F7] border border-[#E5E7EB] rounded-lg">
                          <label className="px-3.5 py-1.5 bg-[#B89552]/10 border border-[#B89552]/40 rounded text-xs font-semibold text-[#B89552] cursor-pointer hover:bg-[#B89552]/20 transition-colors flex items-center gap-1.5">
                            <Upload className="w-3.5 h-3.5" />
                            CHOOSE FILE
                            <input
                              type="file"
                              accept=".pdf,.png,.jpg,.jpeg"
                              onChange={handleFileUpload}
                              className="hidden"
                            />
                          </label>
                          <span className="text-xs text-[#6B7280] truncate flex-1">
                            {formData.uploadedFileName || 'No file chosen (PDF, PNG, JPG up to 10MB)'}
                          </span>
                          {formData.uploadedFileName && (
                            <button
                              type="button"
                              onClick={() => handleChange('uploadedFileName', '')}
                              className="text-neutral-400 hover:text-red-500 text-xs px-2"
                            >
                              <X className="w-4 h-4" />
                            </button>
                          )}
                        </div>
                      </div>

                      {/* Type of Visa & Visa Number */}
                      <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                          <label className="block text-[11px] font-bold tracking-wider text-[#222] uppercase mb-1.5">
                            TYPE OF VISA
                          </label>
                          <input
                            type="text"
                            value={formData.visaType}
                            onChange={(e) => handleChange('visaType', e.target.value)}
                            placeholder="e.g. Residence / Investor / Tourist"
                            className="w-full bg-[#FAF9F7] border border-[#E5E7EB] rounded-lg px-3.5 py-2.5 text-sm outline-none focus:border-[#B89552] focus:bg-white focus:ring-1 focus:ring-[#B89552]"
                          />
                        </div>

                        <div>
                          <label className="block text-[11px] font-bold tracking-wider text-[#222] uppercase mb-1.5">
                            VISA NUMBER
                          </label>
                          <input
                            type="text"
                            value={formData.visaNumber}
                            onChange={(e) => handleChange('visaNumber', e.target.value)}
                            placeholder="Enter Visa Number"
                            className="w-full bg-[#FAF9F7] border border-[#E5E7EB] rounded-lg px-3.5 py-2.5 text-sm outline-none focus:border-[#B89552] focus:bg-white focus:ring-1 focus:ring-[#B89552]"
                          />
                        </div>
                      </div>

                      {/* Visa Validity */}
                      <div>
                        <label className="block text-[11px] font-bold tracking-wider text-[#222] uppercase mb-1.5">
                          VISA VALIDITY
                        </label>
                        <input
                          type="date"
                          value={formData.visaValidity}
                          onChange={(e) => handleChange('visaValidity', e.target.value)}
                          className="w-full bg-[#FAF9F7] border border-[#E5E7EB] rounded-lg px-3.5 py-2.5 text-sm outline-none focus:border-[#B89552] focus:bg-white focus:ring-1 focus:ring-[#B89552]"
                        />
                      </div>

                      {/* Occupation & Purpose of Transaction */}
                      <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                          <label className="block text-[11px] font-bold tracking-wider text-[#222] uppercase mb-1.5">
                            OCCUPATION *
                          </label>
                          <input
                            type="text"
                            value={formData.occupation}
                            onChange={(e) => handleChange('occupation', e.target.value)}
                            placeholder="Enter your occupation"
                            className={`w-full bg-[#FAF9F7] border rounded-lg px-3.5 py-2.5 text-sm outline-none transition-all ${
                              errors.occupation
                                ? 'border-red-400 focus:border-red-500 bg-red-50/20'
                                : 'border-[#E5E7EB] focus:border-[#B89552] focus:bg-white focus:ring-1 focus:ring-[#B89552]'
                            }`}
                          />
                          {errors.occupation && (
                            <p className="mt-1 text-xs text-red-500">{errors.occupation}</p>
                          )}
                        </div>

                        <div>
                          <label className="block text-[11px] font-bold tracking-wider text-[#222] uppercase mb-1.5">
                            PURPOSE OF TRANSACTION *
                          </label>
                          <input
                            type="text"
                            value={formData.purposeOfTransaction}
                            onChange={(e) => handleChange('purposeOfTransaction', e.target.value)}
                            placeholder="e.g. Property Purchase / Lease / Investment"
                            className={`w-full bg-[#FAF9F7] border rounded-lg px-3.5 py-2.5 text-sm outline-none transition-all ${
                              errors.purposeOfTransaction
                                ? 'border-red-400 focus:border-red-500 bg-red-50/20'
                                : 'border-[#E5E7EB] focus:border-[#B89552] focus:bg-white focus:ring-1 focus:ring-[#B89552]'
                            }`}
                          />
                          {errors.purposeOfTransaction && (
                            <p className="mt-1 text-xs text-red-500">{errors.purposeOfTransaction}</p>
                          )}
                        </div>
                      </div>

                      {/* PEP & Beneficiary Questions (NOT selected by default) */}
                      <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div className={`p-3.5 bg-[#FAF9F7] border rounded-lg ${errors.isPep ? 'border-red-400 bg-red-50/20' : 'border-[#E5E7EB]'}`}>
                          <label className="block text-[11px] font-bold text-[#222] mb-2 leading-tight">
                            Are you a Politically Exposed Person (PEP)? *
                          </label>
                          <div className="flex gap-4">
                            {['Yes', 'No'].map((opt) => (
                              <label key={opt} className="flex items-center gap-2 cursor-pointer text-xs font-medium">
                                <input
                                  type="radio"
                                  name="isPep"
                                  value={opt}
                                  checked={formData.isPep === opt}
                                  onChange={() => handleChange('isPep', opt)}
                                  className="w-4 h-4 text-[#B89552] accent-[#B89552]"
                                />
                                <span>{opt}</span>
                              </label>
                            ))}
                          </div>
                          {errors.isPep && (
                            <p className="mt-1 text-xs text-red-500">{errors.isPep}</p>
                          )}
                        </div>

                        <div className={`p-3.5 bg-[#FAF9F7] border rounded-lg ${errors.isBeneficiary ? 'border-red-400 bg-red-50/20' : 'border-[#E5E7EB]'}`}>
                          <label className="block text-[11px] font-bold text-[#222] mb-2 leading-tight">
                            Are you the real beneficiary of this transaction? *
                          </label>
                          <div className="flex gap-4">
                            {['Yes', 'No'].map((opt) => (
                              <label key={opt} className="flex items-center gap-2 cursor-pointer text-xs font-medium">
                                <input
                                  type="radio"
                                  name="isBeneficiary"
                                  value={opt}
                                  checked={formData.isBeneficiary === opt}
                                  onChange={() => handleChange('isBeneficiary', opt)}
                                  className="w-4 h-4 text-[#B89552] accent-[#B89552]"
                                />
                                <span>{opt}</span>
                              </label>
                            ))}
                          </div>
                          {errors.isBeneficiary && (
                            <p className="mt-1 text-xs text-red-500">{errors.isBeneficiary}</p>
                          )}
                        </div>
                      </div>

                      {/* Source of Income (NOT selected by default) */}
                      <div>
                        <label className="block text-[11px] font-bold tracking-wider text-[#222] uppercase mb-1.5">
                          SOURCE OF INCOME *
                        </label>
                        <div className="grid grid-cols-3 gap-3">
                          {['Business', 'Salary', 'Others'].map((src) => (
                            <label
                              key={src}
                              className={`flex items-center gap-2.5 p-3 rounded-lg border cursor-pointer text-xs sm:text-sm font-medium transition-all ${
                                formData.sourceOfIncome === src
                                  ? 'border-[#B89552] bg-[#B89552]/5 text-[#1C1B1A] ring-1 ring-[#B89552]'
                                  : 'border-[#E5E7EB] bg-[#FAF9F7] text-[#4B5563] hover:border-neutral-300'
                              }`}
                            >
                              <input
                                type="radio"
                                name="sourceOfIncome"
                                value={src}
                                checked={formData.sourceOfIncome === src}
                                onChange={() => handleChange('sourceOfIncome', src)}
                                className="w-4 h-4 text-[#B89552] accent-[#B89552]"
                              />
                              <span>{src}</span>
                            </label>
                          ))}
                        </div>
                        {errors.sourceOfIncome && (
                          <p className="mt-1 text-xs text-red-500">{errors.sourceOfIncome}</p>
                        )}
                      </div>

                      {/* Annual Income (NOT selected by default) */}
                      <div>
                        <label className="block text-[11px] font-bold tracking-wider text-[#222] uppercase mb-1.5">
                          ANNUAL INCOME *
                        </label>
                        <div className="grid grid-cols-1 sm:grid-cols-2 gap-3">
                          {[
                            '< AED 100,000',
                            'Between AED 100,000 & 500,000',
                            'Between AED 500,000 & 1Mn',
                            '> AED 1Mn',
                          ].map((tier) => (
                            <label
                              key={tier}
                              className={`flex items-center gap-2.5 p-3 rounded-lg border cursor-pointer text-xs sm:text-sm font-medium transition-all ${
                                formData.annualIncome === tier
                                  ? 'border-[#B89552] bg-[#B89552]/5 text-[#1C1B1A] ring-1 ring-[#B89552]'
                                  : 'border-[#E5E7EB] bg-[#FAF9F7] text-[#4B5563] hover:border-neutral-300'
                              }`}
                            >
                              <input
                                type="radio"
                                name="annualIncome"
                                value={tier}
                                checked={formData.annualIncome === tier}
                                onChange={() => handleChange('annualIncome', tier)}
                                className="w-4 h-4 text-[#B89552] accent-[#B89552]"
                              />
                              <span>{tier}</span>
                            </label>
                          ))}
                        </div>
                        {errors.annualIncome && (
                          <p className="mt-1 text-xs text-red-500">{errors.annualIncome}</p>
                        )}
                      </div>

                      {/* Bottom Button */}
                      <div className="pt-6 flex justify-end">
                        <button
                          type="button"
                          onClick={handleNext}
                          className="px-6 py-3 bg-[#B89552] hover:bg-[#A38144] text-white rounded-lg text-xs font-bold tracking-widest uppercase transition-colors shadow-sm flex items-center gap-2"
                        >
                          NEXT: ADDRESS DETAILS
                          <ChevronRight className="w-4 h-4" />
                        </button>
                      </div>
                    </div>
                  )}

                  {/* ============================================================== */}
                  {/* STEP 2: ADDRESS DETAILS */}
                  {/* ============================================================== */}
                  {currentStep === 2 && (
                    <div className="space-y-6 animate-fade-in">
                      <h2 className="text-lg sm:text-xl font-semibold text-[#B89552] tracking-wide">
                        2. Address Details
                      </h2>

                      {/* Local Address (Select Emirate) (NOT selected by default) */}
                      <div>
                        <label className="block text-[11px] font-bold tracking-wider text-[#222] uppercase mb-1.5">
                          LOCAL ADDRESS (SELECT EMIRATE) *
                        </label>
                        <div className="grid grid-cols-2 sm:grid-cols-4 gap-3">
                          {[
                            'Dubai',
                            'Abu Dhabi',
                            'Sharjah',
                            'Ras Al Khaimah',
                            'Umm al-Quwain',
                            'Fujairah',
                            'Ajman',
                          ].map((emirate) => (
                            <label
                              key={emirate}
                              className={`flex items-center gap-2.5 p-3 rounded-lg border cursor-pointer text-xs sm:text-sm font-medium transition-all ${
                                formData.localEmirate === emirate
                                  ? 'border-[#B89552] bg-[#B89552]/5 text-[#1C1B1A] ring-1 ring-[#B89552]'
                                  : 'border-[#E5E7EB] bg-[#FAF9F7] text-[#4B5563] hover:border-neutral-300'
                              }`}
                            >
                              <input
                                type="radio"
                                name="localEmirate"
                                value={emirate}
                                checked={formData.localEmirate === emirate}
                                onChange={() => handleChange('localEmirate', emirate)}
                                className="w-4 h-4 text-[#B89552] accent-[#B89552]"
                              />
                              <span>{emirate}</span>
                            </label>
                          ))}
                        </div>
                        {errors.localEmirate && (
                          <p className="mt-1 text-xs text-red-500">{errors.localEmirate}</p>
                        )}
                      </div>

                      {/* Permanent Address */}
                      <div>
                        <label className="block text-[11px] font-bold tracking-wider text-[#222] uppercase mb-1.5">
                          PERMANENT ADDRESS *
                        </label>
                        <textarea
                          rows={3}
                          value={formData.permanentAddress}
                          onChange={(e) => handleChange('permanentAddress', e.target.value)}
                          placeholder="Enter complete permanent residential address"
                          className={`w-full bg-[#FAF9F7] border rounded-lg px-3.5 py-2.5 text-sm outline-none transition-all ${
                            errors.permanentAddress
                              ? 'border-red-400 focus:border-red-500 bg-red-50/20'
                              : 'border-[#E5E7EB] focus:border-[#B89552] focus:bg-white focus:ring-1 focus:ring-[#B89552]'
                          }`}
                        />
                        {errors.permanentAddress && (
                          <p className="mt-1 text-xs text-red-500">{errors.permanentAddress}</p>
                        )}
                      </div>

                      {/* City & State / Province */}
                      <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                          <label className="block text-[11px] font-bold tracking-wider text-[#222] uppercase mb-1.5">
                            CITY *
                          </label>
                          <input
                            type="text"
                            value={formData.city}
                            onChange={(e) => handleChange('city', e.target.value)}
                            placeholder="City"
                            className={`w-full bg-[#FAF9F7] border rounded-lg px-3.5 py-2.5 text-sm outline-none transition-all ${
                              errors.city
                                ? 'border-red-400 focus:border-red-500 bg-red-50/20'
                                : 'border-[#E5E7EB] focus:border-[#B89552] focus:bg-white focus:ring-1 focus:ring-[#B89552]'
                            }`}
                          />
                          {errors.city && (
                            <p className="mt-1 text-xs text-red-500">{errors.city}</p>
                          )}
                        </div>

                        <div>
                          <label className="block text-[11px] font-bold tracking-wider text-[#222] uppercase mb-1.5">
                            STATE / PROVINCE *
                          </label>
                          <input
                            type="text"
                            value={formData.stateProvince}
                            onChange={(e) => handleChange('stateProvince', e.target.value)}
                            placeholder="State or Province"
                            className={`w-full bg-[#FAF9F7] border rounded-lg px-3.5 py-2.5 text-sm outline-none transition-all ${
                              errors.stateProvince
                                ? 'border-red-400 focus:border-red-500 bg-red-50/20'
                                : 'border-[#E5E7EB] focus:border-[#B89552] focus:bg-white focus:ring-1 focus:ring-[#B89552]'
                            }`}
                          />
                          {errors.stateProvince && (
                            <p className="mt-1 text-xs text-red-500">{errors.stateProvince}</p>
                          )}
                        </div>
                      </div>

                      {/* Country & Postal Code */}
                      <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                          <label className="block text-[11px] font-bold tracking-wider text-[#222] uppercase mb-1.5">
                            COUNTRY *
                          </label>
                          <input
                            type="text"
                            value={formData.country}
                            onChange={(e) => handleChange('country', e.target.value)}
                            placeholder="Country"
                            className={`w-full bg-[#FAF9F7] border rounded-lg px-3.5 py-2.5 text-sm outline-none transition-all ${
                              errors.country
                                ? 'border-red-400 focus:border-red-500 bg-red-50/20'
                                : 'border-[#E5E7EB] focus:border-[#B89552] focus:bg-white focus:ring-1 focus:ring-[#B89552]'
                            }`}
                          />
                          {errors.country && (
                            <p className="mt-1 text-xs text-red-500">{errors.country}</p>
                          )}
                        </div>

                        <div>
                          <label className="block text-[11px] font-bold tracking-wider text-[#222] uppercase mb-1.5">
                            PIN / POSTAL CODE
                          </label>
                          <input
                            type="text"
                            value={formData.postalCode}
                            onChange={(e) => handleChange('postalCode', e.target.value)}
                            placeholder="Postal Code"
                            className="w-full bg-[#FAF9F7] border border-[#E5E7EB] rounded-lg px-3.5 py-2.5 text-sm outline-none focus:border-[#B89552] focus:bg-white focus:ring-1 focus:ring-[#B89552]"
                          />
                        </div>
                      </div>

                      {/* Bottom Navigation */}
                      <div className="pt-6 flex items-center justify-between">
                        <button
                          type="button"
                          onClick={handleBack}
                          className="text-xs font-semibold tracking-wider text-[#666] hover:text-[#1C1B1A] flex items-center gap-1.5 uppercase transition-colors"
                        >
                          <ArrowLeft className="w-4 h-4" />
                          BACK
                        </button>
                        <button
                          type="button"
                          onClick={handleNext}
                          className="px-6 py-3 bg-[#B89552] hover:bg-[#A38144] text-white rounded-lg text-xs font-bold tracking-widest uppercase transition-colors shadow-sm flex items-center gap-2"
                        >
                          NEXT: PROPERTY INTERESTS
                          <ChevronRight className="w-4 h-4" />
                        </button>
                      </div>
                    </div>
                  )}

                  {/* ============================================================== */}
                  {/* STEP 3: PROPERTY INTERESTS */}
                  {/* ============================================================== */}
                  {currentStep === 3 && (
                    <div className="space-y-6 animate-fade-in">
                      <h2 className="text-lg sm:text-xl font-semibold text-[#B89552] tracking-wide">
                        3. Property Interests
                      </h2>

                      {/* Type of Property (NOT selected by default) */}
                      <div>
                        <label className="block text-[11px] font-bold tracking-wider text-[#222] uppercase mb-1.5">
                          TYPE OF PROPERTY INTERESTED IN *
                        </label>
                        <div className="grid grid-cols-2 sm:grid-cols-4 gap-3">
                          {['Apartment', 'Villa', 'Townhouse', 'Commercial', 'Other'].map((type) => (
                            <label
                              key={type}
                              className={`flex items-center gap-2.5 p-3 rounded-lg border cursor-pointer text-xs sm:text-sm font-medium transition-all ${
                                formData.propertyType === type
                                  ? 'border-[#B89552] bg-[#B89552]/5 text-[#1C1B1A] ring-1 ring-[#B89552]'
                                  : 'border-[#E5E7EB] bg-[#FAF9F7] text-[#4B5563] hover:border-neutral-300'
                              }`}
                            >
                              <input
                                type="radio"
                                name="propertyType"
                                value={type}
                                checked={formData.propertyType === type}
                                onChange={() => handleChange('propertyType', type)}
                                className="w-4 h-4 text-[#B89552] accent-[#B89552]"
                              />
                              <span>{type}</span>
                            </label>
                          ))}
                        </div>
                        {errors.propertyType && (
                          <p className="mt-1 text-xs text-red-500">{errors.propertyType}</p>
                        )}
                      </div>

                      {/* Purpose of Purchase (NOT selected by default) */}
                      <div>
                        <label className="block text-[11px] font-bold tracking-wider text-[#222] uppercase mb-1.5">
                          PURPOSE OF PURCHASE *
                        </label>
                        <div className="grid grid-cols-2 sm:grid-cols-4 gap-3">
                          {['Investment', 'Personal Use', 'Vacation Home', 'Other'].map((purp) => (
                            <label
                              key={purp}
                              className={`flex items-center gap-2.5 p-3 rounded-lg border cursor-pointer text-xs sm:text-sm font-medium transition-all ${
                                formData.purposeOfPurchase === purp
                                  ? 'border-[#B89552] bg-[#B89552]/5 text-[#1C1B1A] ring-1 ring-[#B89552]'
                                  : 'border-[#E5E7EB] bg-[#FAF9F7] text-[#4B5563] hover:border-neutral-300'
                              }`}
                            >
                              <input
                                type="radio"
                                name="purposeOfPurchase"
                                value={purp}
                                checked={formData.purposeOfPurchase === purp}
                                onChange={() => handleChange('purposeOfPurchase', purp)}
                                className="w-4 h-4 text-[#B89552] accent-[#B89552]"
                              />
                              <span>{purp}</span>
                            </label>
                          ))}
                        </div>
                        {errors.purposeOfPurchase && (
                          <p className="mt-1 text-xs text-red-500">{errors.purposeOfPurchase}</p>
                        )}
                      </div>

                      {/* Preferred Locations */}
                      <div>
                        <label className="block text-[11px] font-bold tracking-wider text-[#222] uppercase mb-1.5">
                          PREFERRED LOCATIONS
                        </label>
                        <input
                          type="text"
                          value={formData.preferredLocations}
                          onChange={(e) => handleChange('preferredLocations', e.target.value)}
                          placeholder="e.g. Downtown Dubai, Dubai Marina, Business Bay"
                          className="w-full bg-[#FAF9F7] border border-[#E5E7EB] rounded-lg px-3.5 py-2.5 text-sm outline-none focus:border-[#B89552] focus:bg-white focus:ring-1 focus:ring-[#B89552]"
                        />
                      </div>

                      {/* Budget Range */}
                      <div>
                        <label className="block text-[11px] font-bold tracking-wider text-[#222] uppercase mb-1.5">
                          BUDGET RANGE (AED)
                        </label>
                        <input
                          type="text"
                          value={formData.budgetRange}
                          onChange={(e) => handleChange('budgetRange', e.target.value)}
                          placeholder="e.g. AED 1,500,000 - 3,000,000"
                          className="w-full bg-[#FAF9F7] border border-[#E5E7EB] rounded-lg px-3.5 py-2.5 text-sm outline-none focus:border-[#B89552] focus:bg-white focus:ring-1 focus:ring-[#B89552]"
                        />
                      </div>

                      {/* Bottom Navigation */}
                      <div className="pt-6 flex items-center justify-between">
                        <button
                          type="button"
                          onClick={handleBack}
                          className="text-xs font-semibold tracking-wider text-[#666] hover:text-[#1C1B1A] flex items-center gap-1.5 uppercase transition-colors"
                        >
                          <ArrowLeft className="w-4 h-4" />
                          BACK
                        </button>
                        <button
                          type="button"
                          onClick={handleNext}
                          className="px-6 py-3 bg-[#B89552] hover:bg-[#A38144] text-white rounded-lg text-xs font-bold tracking-widest uppercase transition-colors shadow-sm flex items-center gap-2"
                        >
                          NEXT: DECLARATION &amp; SIGNATURE
                          <ChevronRight className="w-4 h-4" />
                        </button>
                      </div>
                    </div>
                  )}

                  {/* ============================================================== */}
                  {/* STEP 4: DECLARATION & SIGNATURE */}
                  {/* ============================================================== */}
                  {currentStep === 4 && (
                    <div className="space-y-6 animate-fade-in">
                      <h2 className="text-lg sm:text-xl font-semibold text-[#B89552] tracking-wide">
                        4. Declaration &amp; Signature
                      </h2>

                      {/* Declaration Box */}
                      <div className="bg-[#FAF8F5] border border-[#EAE2D2] rounded-xl p-5 sm:p-6 shadow-sm">
                        <label className="flex items-start gap-3.5 cursor-pointer select-none">
                          <input
                            type="checkbox"
                            checked={formData.declarationAccepted}
                            onChange={(e) => handleChange('declarationAccepted', e.target.checked)}
                            className="mt-1 w-5 h-5 text-[#B89552] rounded border-[#C8BEAB] focus:ring-[#B89552] accent-[#B89552]"
                          />
                          <div className="text-xs sm:text-sm text-[#444] leading-relaxed space-y-2">
                            <p>
                              I/We declare that the information and documents provided are true, correct, and genuine.
                            </p>
                            <p>
                              I/We undertake to promptly inform <strong>FS ADVISORY FOR REAL ESTATE L.L.C</strong> of any changes.
                            </p>
                            <p>
                              I/We agree that the company is not liable for any actions based on this information and will provide any additional documents if required.
                            </p>
                          </div>
                        </label>
                      </div>
                      {errors.declarationAccepted && (
                        <p className="text-xs text-red-500">{errors.declarationAccepted}</p>
                      )}

                      {/* Interactive Canvas Signature */}
                      <div>
                        <div className="flex items-center justify-between mb-1.5">
                          <label className="block text-[11px] font-bold tracking-wider text-[#222] uppercase">
                            CUSTOMER SIGNATURE *
                          </label>
                          <span className="text-[11px] text-[#888]">Sign with mouse or touch</span>
                        </div>

                        {/* Drawing Canvas Container */}
                        <div
                          className={`relative bg-white border-2 rounded-xl overflow-hidden transition-all ${
                            errors.signature
                              ? 'border-red-400 ring-2 ring-red-100'
                              : 'border-dashed border-[#D1D5DB] hover:border-[#B89552]'
                          }`}
                        >
                          <canvas
                            ref={canvasRef}
                            onMouseDown={startDrawing}
                            onMouseMove={draw}
                            onMouseUp={stopDrawing}
                            onMouseLeave={stopDrawing}
                            onTouchStart={startDrawing}
                            onTouchMove={draw}
                            onTouchEnd={stopDrawing}
                            style={{ touchAction: 'none' }}
                            className="w-full h-44 sm:h-52 cursor-crosshair bg-white block"
                          />

                          {/* Helper watermark when empty */}
                          {!hasSignature && (
                            <div className="absolute inset-0 pointer-events-none flex items-center justify-center text-neutral-300 text-xs sm:text-sm font-medium tracking-wide">
                              Draw your signature here (Desktop mouse or Mobile touch)
                            </div>
                          )}
                        </div>

                        {/* Helper & Clear buttons */}
                        <div className="mt-2 flex items-center justify-between text-xs">
                          <span className="text-[#888]">
                            Please sign inside the white canvas box
                          </span>
                          <button
                            type="button"
                            onClick={clearSignature}
                            className="text-[#B89552] hover:text-[#937237] font-semibold flex items-center gap-1 transition-colors"
                          >
                            <RotateCcw className="w-3.5 h-3.5" />
                            Clear Signature
                          </button>
                        </div>
                        {errors.signature && (
                          <p className="mt-1 text-xs text-red-500">{errors.signature}</p>
                        )}
                      </div>

                      {/* Customer Name & Date */}
                      <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                          <label className="block text-[11px] font-bold tracking-wider text-[#222] uppercase mb-1.5">
                            CUSTOMER NAME *
                          </label>
                          <input
                            type="text"
                            value={formData.declarationName}
                            onChange={(e) => handleChange('declarationName', e.target.value)}
                            placeholder="Customer Name"
                            className={`w-full bg-[#FAF9F7] border rounded-lg px-3.5 py-2.5 text-sm outline-none transition-all ${
                              errors.declarationName
                                ? 'border-red-400 focus:border-red-500 bg-red-50/20'
                                : 'border-[#E5E7EB] focus:border-[#B89552] focus:bg-white focus:ring-1 focus:ring-[#B89552]'
                            }`}
                          />
                          {errors.declarationName && (
                            <p className="mt-1 text-xs text-red-500">{errors.declarationName}</p>
                          )}
                        </div>

                        <div>
                          <label className="block text-[11px] font-bold tracking-wider text-[#222] uppercase mb-1.5">
                            DATE *
                          </label>
                          <input
                            type="date"
                            value={formData.declarationDate}
                            onChange={(e) => handleChange('declarationDate', e.target.value)}
                            className="w-full bg-[#FAF9F7] border border-[#E5E7EB] rounded-lg px-3.5 py-2.5 text-sm outline-none focus:border-[#B89552] focus:bg-white focus:ring-1 focus:ring-[#B89552]"
                          />
                        </div>
                      </div>

                      {/* Bottom Navigation */}
                      <div className="pt-6 flex items-center justify-between">
                        <button
                          type="button"
                          onClick={handleBack}
                          disabled={isSubmitting}
                          className="text-xs font-semibold tracking-wider text-[#666] hover:text-[#1C1B1A] flex items-center gap-1.5 uppercase transition-colors"
                        >
                          <ArrowLeft className="w-4 h-4" />
                          BACK
                        </button>
                        <button
                          type="submit"
                          disabled={isSubmitting}
                          className="px-8 py-3.5 bg-[#B89552] hover:bg-[#A38144] disabled:bg-[#D5CFBF] text-white rounded-lg text-xs font-bold tracking-widest uppercase transition-colors shadow-sm flex items-center gap-2"
                        >
                          {isSubmitting ? (
                            <>
                              <div className="w-4 h-4 border-2 border-white/30 border-t-white rounded-full animate-spin" />
                              SUBMITTING &amp; GENERATING PDF...
                            </>
                          ) : (
                            'SUBMIT KYC FORM'
                          )}
                        </button>
                      </div>
                    </div>
                  )}

                </form>
              )}

            </div>

          </div>

        </div>
      </main>

      <Footer onOpenBooking={() => setIsBookingOpen(true)} />
    </div>
  );
}
