import React, { useState } from 'react';
import axios from 'axios';
import { Star } from 'lucide-react';

const ReviewForm = ({ destinationId, onReviewAdded }) => {
  const [comment, setComment] = useState('');
  const [rating, setRating] = useState(5);
  const [author, setAuthor] = useState('');
  const [submitting, setSubmitting] = useState(false);

  const handleSubmit = async (e) => {
    e.preventDefault();
    setSubmitting(true);

    try {
      const response = await axios.post('/api/reviews', {
        comment,
        rating,
        author,
        destinationId,
      });
      onReviewAdded(response.data);
      setComment('');
      setRating(5);
      setAuthor('');
    } catch (error) {
      console.error('Error submitting review:', error);
      alert('Възникна грешка при добавянето на отзива');
    } finally {
      setSubmitting(false);
    }
  };

  return (
    <form onSubmit={handleSubmit} className="bg-white rounded-lg shadow-md p-6">
      <div className="mb-4">
        <label className="block text-sm font-medium text-gray-700 mb-2">
          Име
        </label>
        <input
          type="text"
          value={author}
          onChange={(e) => setAuthor(e.target.value)}
          required
          className="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary"
          placeholder="Вашето име"
        />
      </div>

      <div className="mb-4">
        <label className="block text-sm font-medium text-gray-700 mb-2">
          Оценка
        </label>
        <div className="flex space-x-2">
          {[1, 2, 3, 4, 5].map((star) => (
            <button
              key={star}
              type="button"
              onClick={() => setRating(star)}
              className="focus:outline-none"
            >
              <Star
                className={`h-8 w-8 ${
                  star <= rating ? 'text-yellow-500 fill-current' : 'text-gray-300'
                }`}
              />
            </button>
          ))}
        </div>
      </div>

      <div className="mb-4">
        <label className="block text-sm font-medium text-gray-700 mb-2">
          Коментар
        </label>
        <textarea
          value={comment}
          onChange={(e) => setComment(e.target.value)}
          required
          rows={4}
          className="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary"
          placeholder="Споделете вашето впечатление..."
        />
      </div>

      <button
        type="submit"
        disabled={submitting}
        className="w-full bg-primary text-white py-2 px-4 rounded-lg hover:bg-secondary transition-colors disabled:opacity-50"
      >
        {submitting ? 'Изпращане...' : 'Изпрати отзив'}
      </button>
    </form>
  );
};

export default ReviewForm;
