'use client';

import { useState } from 'react';
import { motion, AnimatePresence } from 'framer-motion';
import { Menu, X } from 'lucide-react';
import Link from 'next/link';
import Image from 'next/image';

import { navbarItems } from '@/config/navbarItems';
import coLogo from '../../../public/images/ep-logo-with-tag-line-h-56.png';

export function NavMobile() {
  const [isOpen, setIsOpen] = useState(false);

  const toggleMenu = () => setIsOpen(!isOpen);
  const closeMenu = () => setIsOpen(false);

  return (
    <>
      {/* Company Logo */}
      <Link href='/'>
        <Image
          src={coLogo}
          alt={"Logo"}
          height={56}
          width={165}
        />
      </Link>

      {/* Hamburger Button */}
      <button
        onClick={toggleMenu}
        className="toggleMenuMobile"
        aria-label="Toggle menu"
      >
        <AnimatePresence mode="wait">
          {isOpen ? (
            <motion.div
              key="close"
              initial={{ rotate: -90, opacity: 0 }}
              animate={{ rotate: 0, opacity: 1 }}
              exit={{ rotate: 90, opacity: 0 }}
              transition={{ duration: 0.2 }}
            >
              <X className="w-5 h-7 font-medium text-secondary" />  {/* Close Icon */}
            </motion.div>
          ) : (
            <motion.div
              key="menu"
              initial={{ rotate: 90, opacity: 0 }}
              animate={{ rotate: 0, opacity: 1 }}
              exit={{ rotate: -90, opacity: 0 }}
              transition={{ duration: 0.2 }}
            >
              <Menu className="w-5 h-7 text-secondary" />   {/* Hamburger Icon */}
            </motion.div>
          )}
        </AnimatePresence>
      </button>

      {/* Overlay Menu */}
      <AnimatePresence>
        {isOpen && (
          <>
            {/* Backdrop */}
            <motion.div
              className="fixed top-16 right-0 w-full bg-black bg-opacity-50 z-40"
              initial={{ opacity: 0 }}
              animate={{ opacity: 1 }}
              exit={{ opacity: 0 }}
              onClick={closeMenu}
            />

            {/* Menu Panel */}
            <motion.div
              initial={{ x: '100%' }}
              animate={{ x: 0 }}
              exit={{ x: '100%' }}
              transition={{ type: 'tween', duration: 0.3, ease: 'easeInOut' }}
              className="fixed right-0 top-[68px] h-full w-full max-w-sm bg-gray-800 shadow-2xl z-50"
            >
              <div className="flex flex-col h-full">
                {/* Menu Items */}
                <nav className="flex-1 overflow-y-auto py-8">
                  <ul className="space-y-2 px-6">
                    {navbarItems.map((item, index) => (
                      <motion.li
                        key={item.label}
                        initial={{ opacity: 0, x: 50 }}
                        animate={{ opacity: 1, x: 0 }}
                        exit={{ opacity: 0, x: -30 }}
                        transition={{ delay: index * 0.1 }}
                      >
                        <Link
                          href={item.href}
                          onClick={closeMenu}
                          className="block py-4 px-6 text-lg font-medium text-gray-100 rounded-lg hover:bg-gray-700 transition-colors"
                        >
                          {item.label}
                        </Link>
                      </motion.li>
                    ))}
                  </ul>
                </nav>
              </div>
            </motion.div>
          </>
        )}
      </AnimatePresence>
    </>
  );
}