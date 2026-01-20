import React from 'react';
import { Link, useParams } from 'react-router-dom';

const OrderSuccess = () => {
    const { id } = useParams();

    return (
        <div className="min-h-screen bg-gray-50 flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
            <div className="max-w-md w-full space-y-8 bg-white p-10 rounded-xl shadow-lg text-center">
                <div className="flex justify-center">
                    <div className="bg-green-100 p-4 rounded-full">
                        <svg className="w-16 h-16 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                </div>
                <h2 className="mt-6 text-3xl font-extrabold text-gray-900">Order Placed Successfully!</h2>
                <p className="mt-2 text-sm text-gray-600">
                    Thank you for your purchase. Your order ID is <span className="font-semibold text-primary-600">{id}</span>.
                </p>
                <div className="mt-8 space-y-4">
                    <Link
                        to="/orders"
                        className="w-full flex justify-center py-3 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500"
                    >
                        View Order History
                    </Link>
                    <Link
                        to="/products"
                        className="w-full flex justify-center py-3 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500"
                    >
                        Continue Shopping
                    </Link>
                </div>
            </div>
        </div>
    );
};

export default OrderSuccess;
