import React from 'react';
import { useParams } from 'react-router-dom';

const LeadDetail = () => {
  const { id } = useParams();
  return <div className="text-center py-12"><h2 className="text-2xl">Lead Detail #{id}</h2></div>;
};

export default LeadDetail;
