"use client"

import * as React from "react"
import Link from "next/link"
import { Menu, MenuButton, MenuItems, MenuItem, Transition } from '@headlessui/react';
import { Fragment } from 'react';

import { mnuProject } from "@/config/menu"
import { mnuONM } from "@/config/menu"
import { mnuWater } from "@/config/menu"
import { mnuBiofuel } from "@/config/menu"
import { mnuMaintenance } from "@/config/menu"

export function DropdownNavbar() {
  return (
    <div className="flex justify-between items-center pl-24 mt-4">
      {/* Dropdown Menu for Mechanical Projects */}
      <Menu as="div" className="relative inline-block text-left">
        <div className="">
          {/* Dropdown button trigger */}
          <MenuButton
            className="navbar focus:outline-none"
          >
            MECHANICAL PROJECTS
          </MenuButton>

          <Transition
            as={Fragment}
            enter="transition ease-out duration-100"
            enterFrom="transform opacity-0 scale-95"
            enterTo="transform opacity-100 scale-100"
            leave="transition ease-in duration-75"
            leaveFrom="transform opacity-100 scale-100"
            leaveTo="transform opacity-0 scale-95"
          >
            <MenuItems className="absolute left-0 z-10 mt-2 w-56 origin-top-right rounded-md bg-white shadow-lg ring-1 ring-border ring-opacity-5 focus:outline-none">
              <div className="py-1">
                {mnuProject.map((item) => (
                  <MenuItem key={item.id}>
                    {({ focus: headlessUIActive }) => (
                      <Link
                        href={item.href}
                        className={`block px-4 py-2 text-sm ${headlessUIActive ? 'bg-gray-100 text-gray-900' : 'text-gray-700'
                          }`}
                      >
                        {item.title}
                      </Link>
                    )}
                  </MenuItem>
                ))}
              </div>
            </MenuItems>
          </Transition>
        </div>
      </Menu>

      {/* Dropdown Menu for ONM */}
      <Menu as="div" className="relative inline-block text-left">
        <div className="">
          {/* Dropdown button trigger */}
          <MenuButton
            className="navbar focus:outline-none"
          >
            utility o&m
          </MenuButton>

          <Transition
            as={Fragment}
            enter="transition ease-out duration-100"
            enterFrom="transform opacity-0 scale-95"
            enterTo="transform opacity-100 scale-100"
            leave="transition ease-in duration-75"
            leaveFrom="transform opacity-100 scale-100"
            leaveTo="transform opacity-0 scale-95"
          >
            <MenuItems className="absolute left-0 z-10 mt-2 w-56 origin-top-right rounded-md bg-white shadow-lg ring-1 ring-border ring-opacity-5 focus:outline-none">
              <div className="py-1">
                {mnuONM.map((item) => (
                  <MenuItem key={item.id}>
                    {({ focus: headlessUIActive }) => (
                      <Link
                        href={item.href}
                        className={`block px-4 py-2 text-sm ${headlessUIActive ? 'bg-gray-100 text-gray-900' : 'text-gray-700'
                          }`}
                      >
                        {item.title}
                      </Link>
                    )}
                  </MenuItem>
                ))}
              </div>
            </MenuItems>
          </Transition>
        </div>
      </Menu>

      {/* Dropdown Menu for Water Projects */}
      <Menu as="div" className="relative inline-block text-left">
        <div className="">
          {/* Dropdown button trigger */}
          <MenuButton
            className="navbar focus:outline-none"
          >
            water projects
          </MenuButton>

          <Transition
            as={Fragment}
            enter="transition ease-out duration-100"
            enterFrom="transform opacity-0 scale-95"
            enterTo="transform opacity-100 scale-100"
            leave="transition ease-in duration-75"
            leaveFrom="transform opacity-100 scale-100"
            leaveTo="transform opacity-0 scale-95"
          >
            <MenuItems className="absolute left-0 z-10 mt-2 w-56 origin-top-right rounded-md bg-white shadow-lg ring-1 ring-border ring-opacity-5 focus:outline-none">
              <div className="py-1">
                {mnuWater.map((item) => (
                  <MenuItem key={item.id}>
                    {({ focus: headlessUIActive }) => (
                      <Link
                        href={item.href}
                        className={`block px-4 py-2 text-sm ${headlessUIActive ? 'bg-gray-100 text-gray-900' : 'text-gray-700'
                          }`}
                      >
                        {item.title}
                      </Link>
                    )}
                  </MenuItem>
                ))}
              </div>
            </MenuItems>
          </Transition>
        </div>
      </Menu>

      {/* Dropdown Menu for Maintenance */}
      <Menu as="div" className="relative inline-block text-left">
        <div className="">
          {/* Dropdown button trigger */}
          <MenuButton
            className="navbar focus:outline-none "
          >
            Maintenance
          </MenuButton>

          <Transition
            as={Fragment}
            enter="transition ease-out duration-100"
            enterFrom="transform opacity-0 scale-95"
            enterTo="transform opacity-100 scale-100"
            leave="transition ease-in duration-75"
            leaveFrom="transform opacity-100 scale-100"
            leaveTo="transform opacity-0 scale-95"
          >
            <MenuItems className="absolute left-0 z-10 mt-2 w-56 origin-top-right rounded-md bg-white shadow-lg ring-1 ring-border ring-opacity-5 focus:outline-none">
              <div className="py-1">
                {mnuMaintenance.map((item) => (
                  <MenuItem key={item.id}>
                    {({ focus: headlessUIActive }) => (
                      <Link
                        href={item.href}
                        className={`block px-4 py-2 text-sm ${headlessUIActive ? 'bg-gray-100 text-gray-900' : 'text-gray-700'
                          }`}
                      >
                        {item.title}
                      </Link>
                    )}
                  </MenuItem>
                ))}
              </div>
            </MenuItems>
          </Transition>
        </div>
      </Menu>

      {/* Dropdown Menu for Biofuel Projects */}
      <Menu as="div" className="relative inline-block text-left">
        <div className="">
          {/* Dropdown button trigger */}
          <MenuButton
            className="navbar focus:outline-none "
          >
            biofuel projects
          </MenuButton>

          <Transition
            as={Fragment}
            enter="transition ease-out duration-100"
            enterFrom="transform opacity-0 scale-95"
            enterTo="transform opacity-100 scale-100"
            leave="transition ease-in duration-75"
            leaveFrom="transform opacity-100 scale-100"
            leaveTo="transform opacity-0 scale-95"
          >
            <MenuItems className="absolute left-0 z-10 mt-2 w-56 origin-top-right rounded-md bg-white shadow-lg ring-1 ring-border ring-opacity-5 focus:outline-none">
              <div className="py-1">
                {mnuBiofuel.map((item) => (
                  <MenuItem key={item.id}>
                    {({ focus: headlessUIActive }) => (
                      <Link
                        href={item.href}
                        className={`block px-4 py-2 text-sm ${headlessUIActive ? 'bg-gray-100 text-gray-900' : 'text-gray-700'
                          }`}
                      >
                        {item.title}
                      </Link>
                    )}
                  </MenuItem>
                ))}
              </div>
            </MenuItems>
          </Transition>
        </div>
      </Menu>

      {/* Dropdown Menu for ANIMATION */}
      {/* <Menu as="div" className="relative inline-block text-left">
        <div className="">
          
          <MenuButton
            className="navbar inline-flex justify-center px-4 py-2 text-sm font-medium text-accent hover:text-foreground focus:outline-none focus-visible:ring-2 focus-visible:ring-white/75"
          >
            <span className="navbar">Animation</span>
            
          </MenuButton>

          <Transition
            as={Fragment}
            enter="transition ease-out duration-100"
            enterFrom="transform opacity-0 scale-95"
            enterTo="transform opacity-100 scale-100"
            leave="transition ease-in duration-75"
            leaveFrom="transform opacity-100 scale-100"
            leaveTo="transform opacity-0 scale-95"
          >
            <MenuItems className="absolute left-0 z-10 mt-2 w-56 origin-top-right rounded-md bg-white shadow-lg ring-1 ring-border ring-opacity-5 focus:outline-none">
              <div className="py-1">
                {mnuAnimation.map((item) => (
                  <MenuItem key={item.id}>
                    {({ focus: headlessUIActive }) => (
                      <Link
                        href={item.href}
                        className={`block px-4 py-2 text-sm ${headlessUIActive ? 'bg-gray-100 text-gray-900' : 'text-gray-700'
                          }`}
                      >
                        {item.title}
                      </Link>
                    )}
                  </MenuItem>
                ))}
              </div>
            </MenuItems>
          </Transition>
        </div>
      </Menu> */}
    </div>
  );
}