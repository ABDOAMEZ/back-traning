interface CardProps {
  category?: string;
  title: string;
  description?: string;
  date?: string;
  readTime?: string;
  image?: string;
  link?: string;
}

export default function Card({ category, title, description, date, readTime, image, link = '#' }: CardProps) {
  return (
    <a
      href={link}
      className="group block bg-white rounded-lg overflow-hidden shadow-md hover:shadow-xl transition-shadow duration-300"
    >
      {image && (
        <div className="aspect-video bg-gradient-to-br from-blue-400 to-blue-600 relative overflow-hidden">
          <div className="absolute inset-0 flex items-center justify-center text-white text-6xl opacity-20">
            ✈
          </div>
        </div>
      )}
      <div className="p-6">
        {category && (
          <div className="text-xs font-semibold text-blue-600 uppercase tracking-wide mb-2">
            {category}
          </div>
        )}
        <h3 className="text-xl font-bold text-gray-900 mb-2 group-hover:text-blue-900 transition-colors">
          {title}
        </h3>
        {description && (
          <p className="text-gray-600 mb-4 line-clamp-3">
            {description}
          </p>
        )}
        {(date || readTime) && (
          <div className="flex items-center text-sm text-gray-500 space-x-4">
            {date && <span>{date}</span>}
            {readTime && <span>• {readTime} read</span>}
          </div>
        )}
      </div>
    </a>
  );
}
