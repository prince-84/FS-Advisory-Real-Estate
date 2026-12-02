export type PageStatus = 'Published' | 'Draft';

export type PageTemplate = 'Home' | 'About' | 'Advisory' | 'Opportunities' | 'Services' | 'Insights' | 'Contact' | 'Legal' | 'Custom' | 'Blank';

export type BlockType = 'text' | 'image' | 'button' | 'section';

export interface SectionImage {
  id: string;
  url: string;
  alt?: string;
  caption?: string;
}

export interface BlockItem {
  label: string;
  value: string;
  subtitle?: string; // e.g. Developer ("By Emaar")
  badge?: string; // e.g. Category ("FAMILY LIVING", "LIFESTYLE")
  score?: string; // e.g. FS Score ("92")
  icon?: string; // e.g. Icon path
  image?: string; // e.g. Card preview image
  link?: string; // e.g. Card target link
  rating?: number | string; // e.g. Review star rating (1-5)
}

export interface BlockContent {
  sectionName?: string; // Name of component/section (e.g. Hero Section, Stats Bar)
  category?: string; // e.g. Category tag or eyebrow
  lastUpdated?: string; // e.g. "21 August 2024"
  notice?: string; // e.g. Advisory / disclaimer notice box text
  title?: string;
  subtitle?: string;
  body?: string;
  imageUrl?: string;
  imageAlt?: string;
  images?: SectionImage[]; // 1 or more images per section
  buttonText?: string;
  buttonUrl?: string;
  secondaryButtonText?: string;
  secondaryButtonUrl?: string;
  bannerTitle?: string;
  bannerSubtitle?: string;
  bannerBody?: string;
  bannerButtonText?: string;
  bannerButtonUrl?: string;
  bgColor?: 'white' | 'accent-light';
  alignment?: 'left' | 'center' | 'right';
  fontSize?: 'sm' | 'base' | 'lg' | 'xl' | '2xl';
  items?: BlockItem[];
  isVisible?: boolean; // Section visibility toggle (Show/Hide)
}

export interface PageBlock {
  id: string;
  type: BlockType;
  sectionKey?: string;
  isVisible?: boolean; // Section visibility toggle (Show/Hide)
  content: BlockContent;
}

export interface PageItem {
  id: string;
  title: string;
  slug: string;
  status: PageStatus;
  template: PageTemplate;
  isFixed: boolean; // true = Core/Fixed Website Page, false = Dynamic Custom Page
  lastEdited: string;
  author: string;
  metaTitle?: string;
  metaDescription?: string;
  metaKeywords?: string;
  canonicalUrl?: string;
  blocks: PageBlock[];
}

export interface MediaItem {
  id: string;
  name: string;
  url: string;
  size: string;
  type: string;
  uploadedAt: string;
}

export interface AuthUser {
  id: number | string;
  name: string;
  email: string;
  roles?: string[];
  permissions?: string[];
}

export type CMSView = 'dashboard' | 'pages' | 'editor' | 'media' | 'settings' | 'create-page';
