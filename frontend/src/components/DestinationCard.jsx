import React from 'react';
import { Link } from 'react-router-dom';
import { MapPin, Star } from 'lucide-react';

const DestinationCard = ({ destination }) => {
  return (
    <Link to={`/destination/${destination.id}`}>
      <div className="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition-shadow cursor-pointer">
        {destination.imageUrl ? (
          <img
            src={destination.imageUrl}
            alt={destination.name}
            className="w-full h-48 object-cover"
          />
        ) : (
          <div className="w-full h-48 bg-gradient-to-br from-primary to-accent flex items-center justify-center">
            <MapPin className="h-16 w-16 text-white" />
          </div>
        )}
        <div className="p-4">
          <h3 className="text-xl font-bold text-gray-800 mb-2">{destination.name}</h3>
          <p className="text-gray-600 text-sm mb-3 line-clamp-2">
            {destination.description}
          </p>
          <div className="flex items-center justify-between text-sm">
            <span className="bg-primary/10 text-primary px-2 py-1 rounded-full">
              {destination.category}
            </span>
            <span className="text-gray-500">{destination.region}</span>
          </div>
        </div>
      </div>
    </Link>
  );
};

export default DestinationCard;
