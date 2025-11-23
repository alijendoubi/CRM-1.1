import React from 'react';
import { Link } from 'react-router-dom';

const NotFound = () => {
  return (
    <div className="min-h-screen flex items-center justify-center bg-gray-100">
      <div className="text-center">
        <h1 className="text-6xl font-bold text-gray-800">404</h1>
        <p className="text-xl text-gray-600 mt-4">Page not found</p>
        <Link to="/dashboard" className="mt-6 inline-block px-6 py-3 bg-blue-600 text-white rounded-lg">
          Go to Dashboard
        </Link>
      </div>
    </div>
  );
};

export default NotFound;
