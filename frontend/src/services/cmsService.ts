import api from './api';
import type {
  CmsPage,
  NewsArticle,
  CmsEvent,
  CmsProgram,
  GalleryPhoto,
  WebsiteSettings,
  PaginatedResponse,
} from '../types/cms';

export const cmsService = {
  getSettings: async (): Promise<WebsiteSettings> => {
    const res = await api.get<{ data: WebsiteSettings }>('/settings');
    return res.data.data;
  },

  getPages: async (page = 1, search = ''): Promise<PaginatedResponse<CmsPage>> => {
    const res = await api.get<PaginatedResponse<CmsPage>>('/pages', {
      params: { page, search },
    });
    return res.data;
  },

  getPageBySlug: async (slug: string): Promise<CmsPage> => {
    const res = await api.get<{ data: CmsPage }>(`/pages/${slug}`);
    return res.data.data;
  },

  getNews: async (page = 1, search = ''): Promise<PaginatedResponse<NewsArticle>> => {
    const res = await api.get<PaginatedResponse<NewsArticle>>('/news', {
      params: { page, search },
    });
    return res.data;
  },

  getNewsBySlug: async (slug: string): Promise<NewsArticle> => {
    const res = await api.get<{ data: NewsArticle }>(`/news/${slug}`);
    return res.data.data;
  },

  getEvents: async (filter = '', search = '', page = 1): Promise<PaginatedResponse<CmsEvent>> => {
    const res = await api.get<PaginatedResponse<CmsEvent>>('/events', {
      params: { filter, search, page },
    });
    return res.data;
  },

  getEventById: async (id: number): Promise<CmsEvent> => {
    const res = await api.get<{ data: CmsEvent }>(`/events/${id}`);
    return res.data.data;
  },

  getPrograms: async (status = '', search = '', page = 1): Promise<PaginatedResponse<CmsProgram>> => {
    const res = await api.get<PaginatedResponse<CmsProgram>>('/programs', {
      params: { status, search, page },
    });
    return res.data;
  },

  getProgramById: async (id: number): Promise<CmsProgram> => {
    const res = await api.get<{ data: CmsProgram }>(`/programs/${id}`);
    return res.data.data;
  },

  getGallery: async (category = '', page = 1): Promise<{
    data: GalleryPhoto[];
    categories: string[];
    meta?: PaginatedResponse<GalleryPhoto>['meta'];
  }> => {
    const res = await api.get<PaginatedResponse<GalleryPhoto> & { categories?: string[] }>('/gallery', {
      params: { category, page },
    });
    return {
      data: res.data.data,
      categories: res.data.categories || [],
      meta: res.data.meta,
    };
  },

  sendContactMessage: async (payload: { name: string; email: string; message: string; website?: string }): Promise<{ ok: boolean }> => {
    const res = await api.post<{ ok: boolean }>('/contact', payload);
    return res.data;
  },

  createPaymentIntent: async (amount: number): Promise<{ clientSecret: string }> => {
    const res = await api.post<{ clientSecret: string }>('/create-payment-intent', { amount });
    return res.data;
  },
};
