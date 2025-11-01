'use client';

import { useState } from 'react';
import Link from 'next/link';

const megaMenuData = {
  'About Us': [
    'Governance',
    'Products in Action',
    'Strategy',
    'Worldwide Presence',
    'History'
  ],
  'Products & Services': [
    'Commercial Aircraft',
    'Helicopters',
    'Defence',
    'Space',
    'Security'
  ],
  'Innovation': [
    'Energy Transition',
    'Aircraft Operations',
    'Digital Transformation',
    'Future Aircraft',
    'Innovation Ecosystem'
  ],
  'Sustainability': [
    'Our Approach',
    'Standards',
    'Foundation',
    'Integrity'
  ],
  'Safety': [
    'People Safety',
    'Product Safety',
    'Operations Safety',
    'Investigations'
  ]
};

export default function Header() {
  const [isMenuOpen, setIsMenuOpen] = useState(false);
  const [activeMegaMenu, setActiveMegaMenu] = useState<string | null>(null);
  const [isSearchOpen, setIsSearchOpen] = useState(false);

  return (
    <header className="bg-white border-b border-gray-200 sticky top-0 z-50">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div className="flex justify-between items-center h-16">
          {/* Logo */}
          <div className="flex-shrink-0">
            <Link href="/" className="text-2xl font-bold text-blue-900">
              AIRBUS
            </Link>
          </div>

          {/* Desktop Navigation */}
          <nav className="hidden lg:flex space-x-8">
            {Object.keys(megaMenuData).map((item) => (
              <div
                key={item}
                className="relative"
                onMouseEnter={() => setActiveMegaMenu(item)}
                onMouseLeave={() => setActiveMegaMenu(null)}
              >
                <button className="text-gray-700 hover:text-blue-900 px-3 py-2 text-sm font-medium transition-colors">
                  {item}
                </button>
                
                {activeMegaMenu === item && (
                  <div className="absolute left-0 mt-2 w-64 bg-white shadow-lg border border-gray-200 rounded-md py-2">
                    {megaMenuData[item as keyof typeof megaMenuData].map((subItem) => (
                      <Link
                        key={subItem}
                        href="#"
                        className="block px-4 py-2 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-900 transition-colors"
                      >
                        {subItem}
                      </Link>
                    ))}
                  </div>
                )}
              </div>
            ))}
          </nav>

          {/* Right Side Actions */}
          <div className="flex items-center space-x-4">
            <Link
              href="#"
              className="hidden lg:inline-block text-sm font-medium text-gray-700 hover:text-blue-900 transition-colors"
            >
              Careers
            </Link>
            <Link
              href="#"
              className="hidden lg:inline-block text-sm font-medium text-gray-700 hover:text-blue-900 transition-colors"
            >
              Investors
            </Link>
            <Link
              href="#"
              className="hidden lg:inline-block text-sm font-medium text-gray-700 hover:text-blue-900 transition-colors"
            >
              Newsroom
            </Link>
            
            <button
              onClick={() => setIsSearchOpen(!isSearchOpen)}
              className="text-gray-700 hover:text-blue-900 transition-colors"
              aria-label="Search"
            >
              <svg className="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
              </svg>
            </button>

            {/* Mobile menu button */}
            <button
              onClick={() => setIsMenuOpen(!isMenuOpen)}
              className="lg:hidden text-gray-700 hover:text-blue-900"
              aria-label="Menu"
            >
              <svg className="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                {isMenuOpen ? (
                  <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M6 18L18 6M6 6l12 12" />
                ) : (
                  <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M4 6h16M4 12h16M4 18h16" />
                )}
              </svg>
            </button>
          </div>
        </div>

        {/* Mobile Menu */}
        {isMenuOpen && (
          <div className="lg:hidden py-4 border-t border-gray-200">
            {Object.entries(megaMenuData).map(([category, items]) => (
              <div key={category} className="mb-4">
                <div className="font-semibold text-gray-900 mb-2">{category}</div>
                {items.map((item) => (
                  <Link
                    key={item}
                    href="#"
                    className="block py-2 pl-4 text-sm text-gray-700 hover:text-blue-900"
                  >
                    {item}
                  </Link>
                ))}
              </div>
            ))}
            <div className="border-t border-gray-200 pt-4 mt-4">
              <Link href="#" className="block py-2 text-sm font-medium text-gray-700">Careers</Link>
              <Link href="#" className="block py-2 text-sm font-medium text-gray-700">Investors</Link>
              <Link href="#" className="block py-2 text-sm font-medium text-gray-700">Newsroom</Link>
            </div>
          </div>
        )}

        {/* Search Overlay */}
        {isSearchOpen && (
          <div className="absolute left-0 right-0 top-16 bg-white border-b border-gray-200 shadow-lg p-6">
            <div className="max-w-3xl mx-auto">
              <input
                type="text"
                placeholder="Search..."
                className="w-full px-4 py-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                autoFocus
              />
              <div className="mt-4">
                <p className="text-sm text-gray-600 mb-2">Popular topics:</p>
                <div className="flex flex-wrap gap-2">
                  {['A350', 'Helicopters', 'Sustainability', 'Innovation', 'Careers'].map((topic) => (
                    <Link
                      key={topic}
                      href="#"
                      className="px-3 py-1 bg-gray-100 text-sm text-gray-700 rounded-full hover:bg-blue-50 hover:text-blue-900 transition-colors"
                    >
                      {topic}
                    </Link>
                  ))}
                </div>
              </div>
            </div>
          </div>
        )}
      </div>
    </header>
  );
}
