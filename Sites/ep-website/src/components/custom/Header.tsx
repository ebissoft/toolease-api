import React from 'react'
import Image from 'next/image'
import Link from 'next/link'

import { DropdownNavbar } from './DropdownNavBar'
import { NavBar } from './NavBar'
import { NavMobile } from './NavMobile'

function Header() {
  return (
    <>
    {/* Mobile Header */}
    <div className="xl:hidden">
      <div className="fixed w-screen  bg-white shadow-md flex justify-between items-center h-16 p-2 z-50">
        <NavMobile />
      </div>
    </div>

    {/* Desktop Header */}
    <div className="hidden xl:block">
      <div className="fixed w-full py-2 bg-white shadow-xl flex justify-around items-center h-24 z-50"> 
        <div className="w-10/12 mx-auto">
          <div className="w-full flex justify-between">
            <div className="w-2/12 h-full py-4 flex items-center justify-start">
              <Link href='/'>
                <Image
                  src="/logo/ep-logo-with-tag-line.png"
                  alt="Logo"
                  width={260}
                  height={60}
                  className='cursor-pointer'
                />
              </Link>
            </div>
            <div className="w-10/12 flex flex-col justify-center">
              <NavBar />
              <DropdownNavbar />
            </div>
          </div>
        </div>
      </div>
    </div>
    </>
  )
}

export default Header