import {
  Aboutus,
  Blog,
  Newsletter,
  Career,
  Faq,
  ContactUs
} from '@/config/links';


export const navbarItems: { id: number; label: string; href: string }[] = [
  { id: 1, label: 'Home', href: '/' },
  { id: 2, label: 'About', href: Aboutus },
  { id: 3, label: 'Blogs', href: Blog },
  { id: 4, label: 'FAQ', href: Faq },
  { id: 5, label: 'News Letter', href: Newsletter },
  { id: 6, label: 'Career', href: Career },
  { id: 7, label: 'Contact Us', href: ContactUs },
];