import { defineStore } from 'pinia';

export const useCheckoutStore = defineStore('checkout', {
  state: () => ({
    step: 1,
    form: {
      guest_name: '',
      guest_email: '',
      phone_number: '',
      shipping_receiver_name: '',
      shipping_receiver_phone: '',
      shipping_address: '',
      shipping_province: '',
      shipping_city: '',
      shipping_district: '',
      shipping_postal_code: '',
      shipping_notes: '',
      shipping_method: 'jne_reg',
      payment_method: 'bank_transfer_bca',
      notes: '',
    },
    agreements: {
        dataCorrect: false,
        termsAccepted: false,
    }
  }),
  actions: {
    nextStep() {
      if (this.step < 5) {
        this.step++;
      }
    },
    prevStep() {
      if (this.step > 1) {
        this.step--;
      }
    },
    setStep(step) {
        this.step = step;
    },
    updateFormData(data) {
      this.form = { ...this.form, ...data };
    },
    updateAgreements(data) {
        this.agreements = { ...this.agreements, ...data };
    },
    reset() {
        this.step = 1;
        this.form = {
            guest_name: '',
            guest_email: '',
            phone_number: '',
            shipping_receiver_name: '',
            shipping_receiver_phone: '',
            shipping_address: '',
            shipping_province: '',
            shipping_city: '',
            shipping_district: '',
            shipping_postal_code: '',
            shipping_notes: '',
            shipping_method: 'jne_reg',
            payment_method: 'bank_transfer_bca',
            notes: '',
        };
        this.agreements = {
            dataCorrect: false,
            termsAccepted: false,
        }
    }
  },
});