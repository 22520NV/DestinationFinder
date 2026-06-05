import React, { useState, useEffect } from 'react';
import { useParams, Link } from 'react-router-dom';
import { MapContainer, TileLayer, Marker, Popup } from 'react-leaflet';
import L from 'leaflet';
import { ArrowLeft, Star, MapPin, Calendar } from 'lucide-react';
import ReviewForm from './ReviewForm';
import ReviewList from './ReviewList';
import axios from 'axios';

// Fix for default marker icons
delete L.Icon.Default.prototype._getIconUrl;
L.Icon.Default.mergeOptions({
  iconRetinaUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.7.1/images/marker-icon-2x.png',
  iconUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.7.1/images/marker-icon.png',
  shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.7.1/images/marker-shadow.png',
});

const DestinationDetails = () => {
  const { id } = useParams();
  const [destination, setDestination] = useState(null);
  const [reviews, setReviews] = useState([]);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    fetchDestination();
    fetchReviews();
  }, [id]);

  const fetchDestination = async () => {
    try {
      const response = await axios.get(`/api/destinations/${id}`);
      setDestination(response.data);
    } catch (error) {
      console.error('Error fetching destination:', error);
    } finally {
      setLoading(false);
    }
  };

  const fetchReviews = async () => {
    try {
      const response = await axios.get(`/api/reviews/destination/${id}`);
      setReviews(response.data);
    } catch (error) {
      console.error('Error fetching reviews:', error);
    }
  };

  const handleReviewAdded = (newReview) => {
    setReviews([...reviews, newReview]);
  };

  if (loading) {
    return (
      <div className="flex items-center justify-center min-h-screen">
        <div className="text-xl text-primary">Зареждане...</div>
      </div>
    );
  }

  if (!destination) {
    return (
      <div className="flex items-center justify-center min-h-screen">
        <div className="text-xl text-gray-500">Дестинацията не е намерена</div>
      </div>
    );
  }

  const averageRating = reviews.length > 0
    ? (reviews.reduce((sum, review) => sum + review.rating, 0) / reviews.length).toFixed(1)
    : 'Няма оценки';

  return (
    <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <Link
        to="/"
        className="inline-flex items-center text-primary hover:text-secondary mb-6"
      >
        <ArrowLeft className="h-5 w-5 mr-2" />
        Назад
      </Link>

      <div className="bg-white rounded-xl shadow-lg overflow-hidden mb-8">
        {destination.imageUrl ? (
          <img
            src={destination.imageUrl}
            alt={destination.name}
            className="w-full h-96 object-cover"
          />
        ) : (
          <div className="w-full h-96 bg-gradient-to-br from-primary to-accent flex items-center justify-center">
            <MapPin className="h-24 w-24 text-white" />
          </div>
        )}
        <div className="p-6">
          <div className="flex items-start justify-between mb-4">
            <div>
              <h1 className="text-3xl font-bold text-gray-800 mb-2">{destination.name}</h1>
              <div className="flex items-center space-x-4 text-gray-600">
                <span className="flex items-center">
                  <MapPin className="h-4 w-4 mr-1" />
                  {destination.region}
                </span>
                <span className="bg-primary/10 text-primary px-3 py-1 rounded-full text-sm">
                  {destination.category}
                </span>
              </div>
            </div>
            <div className="flex items-center bg-yellow-100 px-4 py-2 rounded-lg">
              <Star className="h-5 w-5 text-yellow-500 mr-2" />
              <span className="font-bold text-gray-800">{averageRating}</span>
              <span className="text-gray-600 ml-1">({reviews.length} отзива)</span>
            </div>
          </div>

          <p className="text-gray-700 text-lg leading-relaxed mb-6">
            {destination.description}
          </p>

          <div className="border-t pt-6">
            <h2 className="text-xl font-bold text-gray-800 mb-4">Локация</h2>
            <MapContainer
              center={[destination.latitude, destination.longitude]}
              zoom={13}
              style={{ height: '400px', width: '100%' }}
              className="rounded-lg"
            >
              <TileLayer
                url="https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png"
                attribution='&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
              />
              <Marker position={[destination.latitude, destination.longitude]}>
                <Popup>{destination.name}</Popup>
              </Marker>
            </MapContainer>
          </div>
        </div>
      </div>

      <div className="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <div>
          <h2 className="text-2xl font-bold text-gray-800 mb-4">Отзиви</h2>
          <ReviewList reviews={reviews} />
        </div>
        <div>
          <h2 className="text-2xl font-bold text-gray-800 mb-4">Добави отзив</h2>
          <ReviewForm destinationId={destination.id} onReviewAdded={handleReviewAdded} />
        </div>
      </div>
    </div>
  );
};

export default DestinationDetails;
