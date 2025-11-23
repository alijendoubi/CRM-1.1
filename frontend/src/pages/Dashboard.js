import React from 'react';
import { useQuery } from 'react-query';
import { Link } from 'react-router-dom';
import { dashboardAPI, leadsAPI, projectsAPI } from '../services/api';
import { BarChart, Bar, XAxis, YAxis, CartesianGrid, Tooltip, Legend, ResponsiveContainer } from 'recharts';

/**
 * Dashboard Page Component
 */
const Dashboard = () => {
  // Fetch dashboard statistics
  const { data: stats, isLoading: statsLoading } = useQuery(
    'dashboardStats',
    () => dashboardAPI.getStatistics().then(res => res.data),
    { refetchInterval: 30000 } // Refresh every 30 seconds
  );

  const { data: leadStats } = useQuery('leadStats', () =>
    leadsAPI.getStatistics().then(res => res.data)
  );

  const { data: projectStats } = useQuery('projectStats', () =>
    projectsAPI.getStatistics().then(res => res.data)
  );

  // Stat cards data
  const statCards = [
    {
      title: 'Total Leads',
      value: leadStats?.total || 0,
      change: '+12%',
      icon: '👥',
      color: 'blue',
      link: '/leads',
    },
    {
      title: 'Active Projects',
      value: projectStats?.active || 0,
      change: '+8%',
      icon: '🏗️',
      color: 'green',
      link: '/projects',
    },
    {
      title: 'New This Month',
      value: leadStats?.recent || 0,
      change: '+23%',
      icon: '📈',
      color: 'purple',
      link: '/leads',
    },
    {
      title: 'Total Value',
      value: `€${(leadStats?.total_value || 0).toLocaleString()}`,
      change: '+15%',
      icon: '💰',
      color: 'yellow',
      link: '/projects',
    },
  ];

  // Chart data for lead status
  const chartData = leadStats?.by_status
    ? Object.entries(leadStats.by_status).map(([status, count]) => ({
        name: status.replace('_', ' '),
        count: count,
      }))
    : [];

  if (statsLoading) {
    return (
      <div className="flex items-center justify-center h-64">
        <div className="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600"></div>
      </div>
    );
  }

  return (
    <div className="space-y-6">
      {/* Header */}
      <div>
        <h1 className="text-3xl font-bold text-gray-900">Dashboard</h1>
        <p className="text-gray-600">Welcome back! Here's what's happening.</p>
      </div>

      {/* Stat Cards */}
      <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        {statCards.map((stat) => (
          <Link
            key={stat.title}
            to={stat.link}
            className={`bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow border-l-4 border-${stat.color}-500`}
          >
            <div className="flex items-center justify-between">
              <div>
                <p className="text-sm font-medium text-gray-600">{stat.title}</p>
                <p className="text-3xl font-bold text-gray-900 mt-2">{stat.value}</p>
                <p className="text-sm text-green-600 mt-2">{stat.change} from last month</p>
              </div>
              <div className="text-4xl">{stat.icon}</div>
            </div>
          </Link>
        ))}
      </div>

      {/* Charts */}
      <div className="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {/* Lead Status Chart */}
        <div className="bg-white rounded-lg shadow-md p-6">
          <h3 className="text-lg font-semibold text-gray-900 mb-4">
            Leads by Status
          </h3>
          <ResponsiveContainer width="100%" height={300}>
            <BarChart data={chartData}>
              <CartesianGrid strokeDasharray="3 3" />
              <XAxis dataKey="name" />
              <YAxis />
              <Tooltip />
              <Legend />
              <Bar dataKey="count" fill="#3b82f6" />
            </BarChart>
          </ResponsiveContainer>
        </div>

        {/* Recent Activity */}
        <div className="bg-white rounded-lg shadow-md p-6">
          <h3 className="text-lg font-semibold text-gray-900 mb-4">
            Recent Activity
          </h3>
          <div className="space-y-4">
            {stats?.recent_activities?.slice(0, 5).map((activity, index) => (
              <div key={index} className="flex items-start space-x-3">
                <div className="flex-shrink-0 w-2 h-2 bg-blue-600 rounded-full mt-2"></div>
                <div className="flex-1 min-w-0">
                  <p className="text-sm text-gray-900">{activity.description}</p>
                  <p className="text-xs text-gray-500 mt-1">
                    {new Date(activity.created_at).toLocaleString()}
                  </p>
                </div>
              </div>
            )) || (
              <p className="text-gray-500 text-center py-8">No recent activity</p>
            )}
          </div>
        </div>
      </div>

      {/* Quick Actions */}
      <div className="bg-white rounded-lg shadow-md p-6">
        <h3 className="text-lg font-semibold text-gray-900 mb-4">Quick Actions</h3>
        <div className="grid grid-cols-1 md:grid-cols-3 gap-4">
          <Link
            to="/leads?action=create"
            className="flex items-center justify-center px-4 py-3 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700"
          >
            ➕ Create New Lead
          </Link>
          <Link
            to="/projects?action=create"
            className="flex items-center justify-center px-4 py-3 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-green-600 hover:bg-green-700"
          >
            🏗️ Create New Project
          </Link>
          <Link
            to="/calendar?action=create"
            className="flex items-center justify-center px-4 py-3 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-purple-600 hover:bg-purple-700"
          >
            📅 Schedule Event
          </Link>
        </div>
      </div>
    </div>
  );
};

export default Dashboard;
