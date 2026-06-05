import React from 'react';
import { Link } from 'react-router-dom';
import { MapPin, Plus } from 'lucide-react';

const Navbar = () => {
  return (
    <nav className="bg-primary text-white shadow-lg">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div className="flex items-center justify-between h-16">
          <Link to="/" className="flex items-center space-x-2">
            <MapPin className="h-8 w-8" />
            <span className="text-xl font-bold">Скритите кътчета на България</span>
          </Link>
          <div className="flex items-center space-x-4">
            <Link
              to="/"
              className="px-3 py-2 rounded-md hover:bg-secondary transition-colors"
            >
              Начало
            </Link>
            <Link
              to="/add"
              className="flex items-center space-x-1 px-4 py-2 bg-accent rounded-md hover:bg-secondary transition-colors"
            >
              <Plus className="h-5 w-5" />
              <span>Добави място</span>
            </Link>
          </div>
        </div>
      </div>
    </nav>
  );
};

export default Navbar;
