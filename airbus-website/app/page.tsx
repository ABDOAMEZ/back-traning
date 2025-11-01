import Header from '@/components/Header';
import Hero from '@/components/Hero';
import Card from '@/components/Card';
import Carousel from '@/components/Carousel';
import Footer from '@/components/Footer';

export default function Home() {
  const stories = [
    {
      category: 'Innovation',
      title: 'Pioneering Sustainable Aviation',
      description: 'Exploring hydrogen-powered flight and sustainable aviation fuels for a greener future.',
      date: 'Oct 28, 2025',
      readTime: '5 min',
      image: 'placeholder'
    },
    {
      category: 'Technology',
      title: 'Digital Transformation in Aerospace',
      description: 'How AI and machine learning are revolutionizing aircraft design and manufacturing.',
      date: 'Oct 25, 2025',
      readTime: '4 min',
      image: 'placeholder'
    },
    {
      category: 'People',
      title: 'Diversity Drives Innovation',
      description: 'Meet the diverse teams behind our groundbreaking aerospace solutions.',
      date: 'Oct 22, 2025',
      readTime: '6 min',
      image: 'placeholder'
    }
  ];

  const missions = [
    {
      id: 1,
      title: 'Connect',
      description: 'Bringing people together across continents with efficient, comfortable, and sustainable commercial aircraft.'
    },
    {
      id: 2,
      title: 'Serve',
      description: 'Supporting communities worldwide with versatile helicopters for emergency services, transport, and more.'
    },
    {
      id: 3,
      title: 'Protect',
      description: 'Ensuring security and defense capabilities with advanced aerospace and defense systems.'
    },
    {
      id: 4,
      title: 'Explore',
      description: 'Pushing the boundaries of space exploration and satellite technology for a better understanding of our universe.'
    }
  ];

  const news = [
    {
      category: 'Press Release',
      title: 'Airbus Delivers 150th A350 to Major Airline',
      description: 'Milestone achievement in wide-body aircraft program demonstrates continued market confidence.',
      date: 'Oct 30, 2025',
      readTime: '3 min',
      image: 'placeholder'
    },
    {
      category: 'Event',
      title: 'Dubai Airshow 2025: Innovation Showcase',
      description: 'Join us at the world\'s largest aerospace event to see our latest innovations.',
      date: 'Nov 5, 2025',
      readTime: '2 min',
      image: 'placeholder'
    },
    {
      category: 'Announcement',
      title: 'New Partnership for Sustainable Aviation',
      description: 'Collaboration with leading energy companies to accelerate SAF production.',
      date: 'Oct 27, 2025',
      readTime: '4 min',
      image: 'placeholder'
    }
  ];

  return (
    <div className="min-h-screen bg-gray-50">
      <Header />
      <Hero />

      {/* Purpose Statement */}
      <section className="bg-white py-16">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
          <h2 className="text-4xl md:text-5xl font-bold text-gray-900 mb-6">
            Pioneering Sustainable Aerospace
          </h2>
          <p className="text-xl text-gray-600 max-w-3xl mx-auto">
            For a safe and united world. We are committed to innovation, sustainability, 
            and excellence in everything we do.
          </p>
        </div>
      </section>

      {/* Stories Section */}
      <section className="py-16 bg-gray-50">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <div className="flex justify-between items-center mb-8">
            <h2 className="text-3xl font-bold text-gray-900">Our Purpose in Action</h2>
            <a href="#" className="text-blue-600 hover:text-blue-800 font-semibold">
              View All Stories →
            </a>
          </div>
          <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            {stories.map((story, index) => (
              <Card key={index} {...story} />
            ))}
          </div>
        </div>
      </section>

      {/* Missions Carousel */}
      <section className="py-16 bg-white">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <h2 className="text-3xl font-bold text-gray-900 mb-8 text-center">Our Global Missions</h2>
          <div className="max-w-4xl mx-auto">
            <Carousel items={missions} />
          </div>
        </div>
      </section>

      {/* Careers Section */}
      <section className="py-16 bg-blue-900 text-white">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <div className="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div>
              <h2 className="text-4xl font-bold mb-6">Join Our Team</h2>
              <p className="text-xl mb-8 opacity-90">
                Be part of a global community of innovators, engineers, and dreamers 
                shaping the future of aerospace.
              </p>
              <div className="grid grid-cols-3 gap-6 mb-8">
                <div>
                  <div className="text-4xl font-bold mb-2">157,000+</div>
                  <div className="text-sm opacity-80">Employees</div>
                </div>
                <div>
                  <div className="text-4xl font-bold mb-2">160+</div>
                  <div className="text-sm opacity-80">Nationalities</div>
                </div>
                <div>
                  <div className="text-4xl font-bold mb-2">180</div>
                  <div className="text-sm opacity-80">Locations</div>
                </div>
              </div>
              <a
                href="#"
                className="inline-block bg-white text-blue-900 px-8 py-3 rounded-md font-semibold hover:bg-gray-100 transition-colors"
              >
                Explore Careers
              </a>
            </div>
            <div className="grid grid-cols-2 gap-4">
              {[1, 2, 3, 4].map((i) => (
                <div key={i} className="aspect-square bg-blue-800 rounded-lg flex items-center justify-center text-6xl opacity-50">
                  👤
                </div>
              ))}
            </div>
          </div>
        </div>
      </section>

      {/* News Section */}
      <section className="py-16 bg-gray-50">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <div className="flex justify-between items-center mb-8">
            <h2 className="text-3xl font-bold text-gray-900">Latest News</h2>
            <a href="#" className="text-blue-600 hover:text-blue-800 font-semibold">
              Visit Newsroom →
            </a>
          </div>
          <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            {news.map((item, index) => (
              <Card key={index} {...item} />
            ))}
          </div>
        </div>
      </section>

      {/* Financial Results */}
      <section className="py-16 bg-white">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <h2 className="text-3xl font-bold text-gray-900 mb-8 text-center">Q3 2025 Financial Highlights</h2>
          <div className="grid grid-cols-1 md:grid-cols-4 gap-8">
            <div className="text-center p-6 bg-gray-50 rounded-lg">
              <div className="text-4xl font-bold text-blue-900 mb-2">€15.7B</div>
              <div className="text-gray-600">Revenue</div>
            </div>
            <div className="text-center p-6 bg-gray-50 rounded-lg">
              <div className="text-4xl font-bold text-blue-900 mb-2">€1.2B</div>
              <div className="text-gray-600">EBIT</div>
            </div>
            <div className="text-center p-6 bg-gray-50 rounded-lg">
              <div className="text-4xl font-bold text-blue-900 mb-2">142</div>
              <div className="text-gray-600">Aircraft Delivered</div>
            </div>
            <div className="text-center p-6 bg-gray-50 rounded-lg">
              <div className="text-4xl font-bold text-blue-900 mb-2">€145.20</div>
              <div className="text-gray-600">Share Price</div>
            </div>
          </div>
          <div className="text-center mt-8">
            <a
              href="#"
              className="inline-block text-blue-600 hover:text-blue-800 font-semibold"
            >
              View Full Financial Report →
            </a>
          </div>
        </div>
      </section>

      <Footer />
    </div>
  );
}
