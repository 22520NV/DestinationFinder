import React, { useState, useEffect } from 'react';
import { MapContainer, TileLayer, Marker, Popup } from 'react-leaflet';
import L from 'leaflet';
import DestinationCard from './DestinationCard';
import SearchBar from './SearchBar';
import FilterPanel from './FilterPanel';
import axios from 'axios';

// Fix for default marker icons
delete L.Icon.Default.prototype._getIconUrl;
L.Icon.Default.mergeOptions({
  iconRetinaUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.7.1/images/marker-icon-2x.png',
  iconUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.7.1/images/marker-icon.png',
  shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.7.1/images/marker-shadow.png',
});

const Home = () => {
  const [destinations, setDestinations] = useState([]);
  const [filteredDestinations, setFilteredDestinations] = useState([]);
  const [selectedRegion, setSelectedRegion] = useState('');
  const [selectedCategory, setSelectedCategory] = useState('');
  const [searchKeyword, setSearchKeyword] = useState('');
  const [loading, setLoading] = useState(true);
  const [showMap, setShowMap] = useState(true);

  const regions = ['София', 'Пловдив', 'Варна', 'Бургас', 'Русе', 'Стара Загора', 'Плевен', 'Велико Търново', 'Други'];
  const categories = ['Екопътека', 'Природна забележителност', 'Водопад', 'Пещера', 'Каньон', 'Езеро', 'Планина', 'Село'];

  useEffect(() => {
    fetchDestinations();
  }, []);

  useEffect(() => {
    filterDestinations();
  }, [destinations, selectedRegion, selectedCategory, searchKeyword]);

  const fetchDestinations = async () => {
    try {
      const response = await axios.get('/api/destinations');
      setDestinations(response.data);
      setFilteredDestinations(response.data);
    } catch (error) {
      console.error('Error fetching destinations:', error);
    } finally {
      setLoading(false);
    }
  };

  const filterDestinations = () => {
    let filtered = [...destinations];

    if (selectedRegion) {
      filtered = filtered.filter(d => d.region === selectedRegion);
    }

    if (selectedCategory) {
      filtered = filtered.filter(d => d.category === selectedCategory);
    }

    if (searchKeyword) {
      const keyword = searchKeyword.toLowerCase();
      filtered = filtered.filter(d => 
        d.name.toLowerCase().includes(keyword) || 
        d.description.toLowerCase().includes(keyword)
      );
    }

    setFilteredDestinations(filtered);
  };

  const handleSearch = (keyword) => {
    setSearchKeyword(keyword);
  };

  if (loading) {
    return (
      <div className="flex items-center justify-center min-h-screen">
        <div className="text-xl text-primary">Зареждане...</div>
      </div>
    );
  }

  return (
    <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <div className="mb-8">
        <h1 className="text-4xl font-bold text-gray-800 mb-2">
          Открий скритите кътчета на България
        </h1>
        <p className="text-gray-600">
          Разгледай малко известни, но красиви места в България
        </p>
      </div>

      <SearchBar onSearch={handleSearch} />

      <div className="flex gap-4 mb-6">
        <button
          onClick={() => setShowMap(true)}
          className={`px-4 py-2 rounded-lg ${showMap ? 'bg-primary text-white' : 'bg-gray-200'}`}
        >
          Карта
        </button>
        <button
          onClick={() => setShowMap(false)}
          className={`px-4 py-2 rounded-lg ${!showMap ? 'bg-primary text-white' : 'bg-gray-200'}`}
        >
          Списък
        </button>
      </div>

      <FilterPanel
        regions={regions}
        categories={categories}
        selectedRegion={selectedRegion}
        selectedCategory={selectedCategory}
        onRegionChange={setSelectedRegion}
        onCategoryChange={setSelectedCategory}
      />

      {showMap ? (
        <div className="mb-8">
          <MapContainer
            center={[42.7339, 25.4858]}
            zoom={7}
            style={{ height: '500px', width: '100%' }}
            className="rounded-lg shadow-lg"
          >
            <TileLayer
              url="https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png"
              attribution='&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
            />
            {filteredDestinations.map((destination) => (
              <Marker
                key={destination.id}
                position={[destination.latitude, destination.longitude]}
              >
                <Popup>
                  <div className="p-2">
                    <h3 className="font-bold text-lg">{destination.name}</h3>
                    <p className="text-sm text-gray-600">{destination.category}</p>
                    <p className="text-sm text-gray-600">{destination.region}</p>
                  </div>
                </Popup>
              </Marker>
            ))}
          </MapContainer>
        </div>
      ) : (
        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
          {filteredDestinations.map((destination) => (
            <DestinationCard key={destination.id} destination={destination} />
          ))}
        </div>
      )}

      {filteredDestinations.length === 0 && (
        <div className="text-center py-12 text-gray-500">
          <p className="text-xl">Няма намерени дестинации</p>
        </div>
      )}
    </div>
  );
};

export default Home;
