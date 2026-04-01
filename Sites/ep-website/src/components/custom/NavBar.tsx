
import Link from 'next/link'

import { navbarItems } from '@/config/navbarItems';

const CONTACT_US_LABEL = 'Contact Us';

export function NavBar() {
  return (
    <ul className="flex justify-end items-center space-x-2 text-sm font-medium">
      {navbarItems.map((item) => {
        const isContact = item.label === CONTACT_US_LABEL;

        return (
          <li key={item.id}>
            <Link
              href={item.href}
              className={
                isContact
                  ? // Contact Us → red full button
                  'inline-block px-6 py-2 rounded-md bg-accent text-accent-foreground font-medium text-center hover:bg-gray-700 transition transform duration-500'
                  : // Regular navbar item
                  'inline-block text-foreground/80 font-normal px-4 py-2 hover:text-accent hover:underline '
              }
            >
              {item.label}
            </Link>
          </li>
        );
      })}
    </ul>
  );
}






