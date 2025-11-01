import Link from 'next/link';

export default function Footer() {
  const footerSections = {
    'Company': ['About Us', 'Leadership', 'Worldwide Presence', 'History', 'Ethics & Compliance'],
    'Products': ['Commercial Aircraft', 'Helicopters', 'Defence & Space', 'Innovation', 'Services'],
    'Resources': ['Newsroom', 'Media Library', 'Investors', 'Suppliers', 'Customer Portal'],
    'Careers': ['Working at Airbus', 'Job Opportunities', 'Students & Graduates', 'Diversity & Inclusion']
  };

  return (
    <footer className="bg-gray-900 text-white">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        {/* Main Footer Content */}
        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 mb-8">
          {Object.entries(footerSections).map(([title, links]) => (
            <div key={title}>
              <h3 className="text-lg font-semibold mb-4">{title}</h3>
              <ul className="space-y-2">
                {links.map((link) => (
                  <li key={link}>
                    <Link
                      href="#"
                      className="text-gray-400 hover:text-white transition-colors text-sm"
                    >
                      {link}
                    </Link>
                  </li>
                ))}
              </ul>
            </div>
          ))}
        </div>

        {/* Social Media */}
        <div className="border-t border-gray-800 pt-8 mb-8">
          <h3 className="text-lg font-semibold mb-4">Follow Us</h3>
          <div className="flex space-x-6">
            {['LinkedIn', 'Twitter', 'Facebook', 'Instagram', 'YouTube'].map((platform) => (
              <Link
                key={platform}
                href="#"
                className="text-gray-400 hover:text-white transition-colors"
              >
                {platform}
              </Link>
            ))}
          </div>
        </div>

        {/* Bottom Footer */}
        <div className="border-t border-gray-800 pt-8">
          <div className="flex flex-col md:flex-row justify-between items-center space-y-4 md:space-y-0">
            <div className="text-2xl font-bold">AIRBUS</div>
            <div className="flex flex-wrap justify-center gap-4 text-sm text-gray-400">
              <Link href="#" className="hover:text-white transition-colors">Terms of Use</Link>
              <Link href="#" className="hover:text-white transition-colors">Privacy Policy</Link>
              <Link href="#" className="hover:text-white transition-colors">Cookie Settings</Link>
              <Link href="#" className="hover:text-white transition-colors">Accessibility</Link>
              <Link href="#" className="hover:text-white transition-colors">Contact</Link>
            </div>
          </div>
          <div className="text-center mt-6 text-sm text-gray-500">
            © {new Date().getFullYear()} Airbus. All rights reserved.
          </div>
        </div>
      </div>
    </footer>
  );
}
