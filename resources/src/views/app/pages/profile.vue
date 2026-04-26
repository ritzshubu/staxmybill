<template>
  <div class="main-content">
    <breadcumb :page="$t('profil')" :folder="$t('Settings')"/>
    <div v-if="isLoading" class="loading_page spinner spinner-primary mr-3"></div>

    <div v-if="!isLoading" class="profile-page">
      <!-- Profile Header Card -->
      <div class="profile-header-card">
        <div class="profile-banner">
          <div class="profile-banner-pattern"></div>
        </div>
        <div class="profile-header-content">
          <div class="profile-avatar-wrap">
            <img
              v-if="avatar"
              class="profile-avatar-img"
              :src="$imgUrl('avatar', avatar)"
              alt="avatar"
            />
            <div v-else class="profile-avatar-placeholder">
              {{ username ? username.charAt(0).toUpperCase() : 'U' }}
            </div>
          </div>
          <div class="profile-header-info">
            <h3 class="profile-display-name">{{ user.firstname }} {{ user.lastname }}</h3>
            <div class="profile-meta">
              <span class="profile-username">@{{ username }}</span>
              <span v-if="user.email" class="profile-meta-dot"></span>
              <span v-if="user.email" class="profile-email">{{ user.email }}</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Profile Details Card -->
      <div class="profile-section-card">
        <div class="profile-section-header">
          <i class="i-Administrator profile-section-icon"></i>
          <h5 class="profile-section-title">{{ $t('profil') }}</h5>
        </div>
        <validation-observer ref="Update_Profile">
          <b-form @submit.prevent="Submit_Profile" enctype="multipart/form-data">
            <b-row>
              <b-col md="6" sm="12">
                <validation-provider
                  name="Firstname"
                  :rules="{ required: true , min:4 , max:20}"
                  v-slot="validationContext"
                >
                  <b-form-group :label="$t('Firstname') + ' ' + '*'">
                    <b-form-input
                      :state="getValidationState(validationContext)"
                      aria-describedby="Firstname-feedback"
                      label="Firstname"
                      v-model="user.firstname"
                    ></b-form-input>
                    <b-form-invalid-feedback
                      id="Firstname-feedback"
                    >{{ validationContext.errors[0] }}</b-form-invalid-feedback>
                  </b-form-group>
                </validation-provider>
              </b-col>

              <b-col md="6" sm="12">
                <validation-provider
                  name="lastname"
                  :rules="{ required: true , min:4 , max:20}"
                  v-slot="validationContext"
                >
                  <b-form-group :label="$t('lastname') + ' ' + '*'">
                    <b-form-input
                      :state="getValidationState(validationContext)"
                      aria-describedby="lastname-feedback"
                      label="lastname"
                      v-model="user.lastname"
                    ></b-form-input>
                    <b-form-invalid-feedback
                      id="lastname-feedback"
                    >{{ validationContext.errors[0] }}</b-form-invalid-feedback>
                  </b-form-group>
                </validation-provider>
              </b-col>

              <b-col md="6" sm="12">
                <validation-provider
                  name="username"
                  :rules="{ required: true , min:4 , max:20}"
                  v-slot="validationContext"
                >
                  <b-form-group :label="$t('username') + ' ' + '*'">
                    <b-form-input
                      :state="getValidationState(validationContext)"
                      aria-describedby="username-feedback"
                      label="username"
                      v-model="user.username"
                    ></b-form-input>
                    <b-form-invalid-feedback
                      id="username-feedback"
                    >{{ validationContext.errors[0] }}</b-form-invalid-feedback>
                  </b-form-group>
                </validation-provider>
              </b-col>

              <b-col md="6" sm="12">
                <validation-provider
                  name="Phone"
                  :rules="{ required: true}"
                  v-slot="validationContext"
                >
                  <b-form-group :label="$t('Phone') + ' ' + '*'">
                    <b-form-input
                      :state="getValidationState(validationContext)"
                      aria-describedby="Phone-feedback"
                      label="Phone"
                      v-model="user.phone"
                    ></b-form-input>
                    <b-form-invalid-feedback id="Phone-feedback">{{ validationContext.errors[0] }}</b-form-invalid-feedback>
                  </b-form-group>
                </validation-provider>
              </b-col>

              <b-col md="6" sm="12">
                <validation-provider
                  name="Email"
                  :rules="{ required: true}"
                  v-slot="validationContext"
                >
                  <b-form-group :label="$t('Email') + ' ' + '*'">
                    <b-form-input
                      :state="getValidationState(validationContext)"
                      aria-describedby="Email-feedback"
                      label="Email"
                      v-model="user.email"
                    ></b-form-input>
                    <b-form-invalid-feedback id="Email-feedback">{{ validationContext.errors[0] }}</b-form-invalid-feedback>
                  </b-form-group>
                </validation-provider>
              </b-col>

              <b-col md="6" sm="12">
                <validation-provider name="Avatar" ref="Avatar" rules="mimes:image/*|size:200">
                  <b-form-group slot-scope="{validate, valid, errors }" :label="$t('UserImage')">
                    <input
                      :state="errors[0] ? false : (valid ? true : null)"
                      :class="{'is-invalid': !!errors.length}"
                      @change="onFileSelected"
                      label="Choose Avatar"
                      type="file"
                    >
                    <b-form-invalid-feedback id="Avatar-feedback">{{ errors[0] }}</b-form-invalid-feedback>
                  </b-form-group>
                </validation-provider>
              </b-col>

              <b-col md="12" class="mt-3">
                <b-button variant="primary" type="submit" class="profile-submit-btn">
                  <i class="i-Yes me-2 font-weight-bold"></i> {{$t('submit')}}
                </b-button>
              </b-col>
            </b-row>
          </b-form>
        </validation-observer>
      </div>

      <!-- Password Update Card -->
      <div class="profile-section-card">
        <div class="profile-section-header">
          <i class="i-Lock-2 profile-section-icon"></i>
          <h5 class="profile-section-title">{{ $t('ChangePassword') }}</h5>
        </div>
        <validation-observer ref="Update_Password">
          <b-form @submit.prevent="Submit_Password">
            <b-row>
              <b-col md="4" sm="12">
                <validation-provider
                  name="Current password"
                  :rules="{ required: true }"
                  v-slot="validationContext"
                >
                  <b-form-group :label="$t('CurrentPassword') + ' *'">
                    <b-form-input
                      type="password"
                      :state="getValidationState(validationContext)"
                      aria-describedby="current-password-feedback"
                      v-model="passwordForm.current_password"
                    ></b-form-input>
                    <b-form-invalid-feedback id="current-password-feedback">
                      {{ validationContext.errors[0] }}
                    </b-form-invalid-feedback>
                  </b-form-group>
                </validation-provider>
              </b-col>

              <b-col md="4" sm="12">
                <validation-provider
                  vid="new_password"
                  name="New password"
                  :rules="{ required: true, min:6 }"
                  v-slot="validationContext"
                >
                  <b-form-group :label="$t('Newpassword') + ' *'">
                    <b-form-input
                      type="password"
                      :state="getValidationState(validationContext)"
                      aria-describedby="new-password-feedback"
                      v-model="passwordForm.new_password"
                    ></b-form-input>
                    <b-form-invalid-feedback id="new-password-feedback">
                      {{ validationContext.errors[0] }}
                    </b-form-invalid-feedback>
                  </b-form-group>
                </validation-provider>
              </b-col>

              <b-col md="4" sm="12">
                <validation-provider
                  name="Confirm password"
                  :rules="{ required: true, confirmed: 'new_password' }"
                  v-slot="validationContext"
                >
                  <b-form-group :label="$t('ConfirmPassword') + ' *'">
                    <b-form-input
                      type="password"
                      :state="getValidationState(validationContext)"
                      aria-describedby="confirm-password-feedback"
                      v-model="passwordForm.new_password_confirmation"
                    ></b-form-input>
                    <b-form-invalid-feedback id="confirm-password-feedback">
                      {{ validationContext.errors[0] }}
                    </b-form-invalid-feedback>
                  </b-form-group>
                </validation-provider>
              </b-col>

              <b-col md="12" class="mt-3">
                <b-button variant="primary" type="submit" class="profile-submit-btn">
                  <i class="i-Yes me-2 font-weight-bold"></i> {{ $t('UpdatePassword') }}
                </b-button>
              </b-col>
            </b-row>
          </b-form>
        </validation-observer>
      </div>
    </div>

  </div>
</template>


<script>
import NProgress from "nprogress";
import { mapGetters, mapActions } from "vuex";

export default {
  metaInfo: {
    // if no subcomponents specify a metaInfo.title, this title will be used
    title: "Profile"
  },
  data() {
    return {
      data: new FormData(),
      avatar: "",
      username: "",
      isLoading: true,
      user: {
        id: "",
        firstname: "",
        lastname: "",
        username: "",
        email: "",
        phone: "",
        avatar: ""
      },
      passwordForm: {
        current_password: "",
        new_password: "",
        new_password_confirmation: ""
      },

    };
  },

  computed: {
    ...mapGetters(["currentUser"])
  },

  methods: {
    //------------- Submit Update Profile
    Submit_Profile() {
      this.$refs.Update_Profile.validate().then(success => {
        if (!success) {
          this.makeToast(
            "danger",
            this.$t("Please_fill_the_form_correctly"),
            this.$t("Failed")
          );
        } else {
          this.Update_Profile();
        }
      });
    },

    //------ Toast
    makeToast(variant, msg, title) {
      this.$root.$bvToast.toast(msg, {
        title: title,
        variant: variant,
        solid: true
      });
    },

    //------ Validation State fields
    getValidationState({ dirty, validated, valid = null }) {
      return dirty || validated ? valid : null;
    },

    //------------------ Get Profile Info ----------------------\\
    Get_Profile_Info() {
      axios
        .get("Get_user_profile")
        .then(response => {
          this.user = response.data.user;
          this.avatar = this.currentUser.avatar;
          this.username = this.currentUser.username;
          this.isLoading = false;
        })
        .catch(response => {
          this.isLoading = false;
        });
    },


    //------------------------------ Event Upload Avatar -------------------------------\\
    async onFileSelected(e) {
      const { valid } = await this.$refs.Avatar.validate(e);

      if (valid) {
        this.user.avatar = e.target.files[0];
      } else {
        this.user.avatar = "";
      }
    },

    //------------------ Update Profile ----------------------\\
    Update_Profile() {
      // Start the progress bar.
      NProgress.start();
      NProgress.set(0.1);
      var self = this;
      self.data.append("firstname", self.user.firstname);
      self.data.append("lastname", self.user.lastname);
      self.data.append("username", self.user.username);
      self.data.append("email", self.user.email);
      self.data.append("phone", self.user.phone);
      self.data.append("avatar", self.user.avatar);
      self.data.append("_method", "put");

      axios
        .post("update_user_profile/" + self.user.id, self.data)
        .then(response => {
          this.makeToast(
            "success",
            this.$t("Successfully_Updated"),
            this.$t("Success")
          );
          NProgress.done(), 500;

          setTimeout(() => {
            this.Get_Profile_Info();
            if (this.$refs.Update_Profile) {
              this.$refs.Update_Profile.reset();
            }
          }, 500);
        })
        .catch(error => {
          NProgress.done(), 500;
        });
    },

    // ------------------ Update Password ----------------------\\
    Submit_Password() {
      this.$refs.Update_Password.validate().then(success => {
        if (!success) {
          this.makeToast(
            "danger",
            this.$t("Please_fill_the_form_correctly"),
            this.$t("Failed")
          );
        } else {
          this.Update_Password();
        }
      });
    },

    Update_Password() {
      NProgress.start();
      NProgress.set(0.1);

      axios
        .post("update_user_password", {
          current_password: this.passwordForm.current_password,
          new_password: this.passwordForm.new_password,
          new_password_confirmation: this.passwordForm.new_password_confirmation
        })
        .then(() => {
          this.makeToast(
            "success",
            this.$t("PasswordUpdated"),
            this.$t("Success")
          );
          this.passwordForm.current_password = "";
          this.passwordForm.new_password = "";
          this.passwordForm.new_password_confirmation = "";
          if (this.$refs.Update_Password) {
            this.$refs.Update_Password.reset();
          }
          NProgress.done();
        })
        .catch(error => {
          NProgress.done();
          if (error.response && error.response.status === 422) {
            const msg =
              (error.response.data && error.response.data.message) ||
              this.$t("CurrentPasswordIncorrect");
            this.makeToast("danger", msg, this.$t("Failed"));
          }
        });
    }
  }, // END METHODS

  //----------------------------- Created function-------------------
  created: function() {
    this.Get_Profile_Info();
  }
};
</script>

<style scoped>
.profile-page {
  max-width: 900px;
  margin: 0 auto;
}

/* ── Header card ── */
.profile-header-card {
  border-radius: 12px;
  background: #fff;
  box-shadow: 0 1px 3px rgba(0,0,0,.08), 0 4px 12px rgba(0,0,0,.04);
  margin-bottom: 24px;
}

.profile-banner {
  height: 160px;
  background: linear-gradient(135deg, #4e54c8 0%, #6c63ff 50%, #8f94fb 100%);
  border-radius: 12px 12px 0 0;
  position: relative;
  overflow: hidden;
}

.profile-banner-pattern {
  position: absolute;
  inset: 0;
  opacity: 0.1;
  background-image:
    radial-gradient(circle at 20% 50%, #fff 1px, transparent 1px),
    radial-gradient(circle at 80% 20%, #fff 1.5px, transparent 1.5px),
    radial-gradient(circle at 60% 80%, #fff 1px, transparent 1px);
  background-size: 60px 60px, 80px 80px, 50px 50px;
}

.profile-header-content {
  display: flex;
  align-items: flex-start;
  gap: 22px;
  padding: 0 32px 28px;
  margin-top: -52px;
  position: relative;
  z-index: 2;
}

.profile-avatar-wrap {
  flex-shrink: 0;
}

.profile-avatar-img {
  width: 104px;
  height: 104px;
  border-radius: 50%;
  object-fit: cover;
  border: 5px solid #fff;
  box-shadow: 0 4px 14px rgba(0,0,0,.15);
  background: #f0f0f0;
  display: block;
}

.profile-avatar-placeholder {
  width: 104px;
  height: 104px;
  border-radius: 50%;
  border: 5px solid #fff;
  box-shadow: 0 4px 14px rgba(0,0,0,.15);
  background: linear-gradient(135deg, #667eea, #764ba2);
  color: #fff;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 38px;
  font-weight: 600;
}

.profile-header-info {
  display: flex;
  flex-direction: column;
  padding-top: 58px;
  min-width: 0;
  flex: 1;
}

.profile-display-name {
  font-size: 22px;
  font-weight: 700;
  margin: 0 0 2px;
  color: #1a1a2e;
  line-height: 1.3;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.profile-meta {
  display: flex;
  align-items: center;
  gap: 8px;
  flex-wrap: wrap;
}

.profile-username {
  font-size: 14px;
  color: #6c757d;
  line-height: 1.5;
}

.profile-meta-dot {
  width: 4px;
  height: 4px;
  border-radius: 50%;
  background: #c4c9d4;
  flex-shrink: 0;
}

.profile-email {
  font-size: 14px;
  color: #8a94a6;
  line-height: 1.5;
}

/* ── Section cards ── */
.profile-section-card {
  border-radius: 12px;
  background: #fff;
  box-shadow: 0 1px 3px rgba(0,0,0,.08), 0 4px 12px rgba(0,0,0,.04);
  padding: 28px;
  margin-bottom: 24px;
}

.profile-section-header {
  display: flex;
  align-items: center;
  gap: 10px;
  margin-bottom: 24px;
  padding-bottom: 16px;
  border-bottom: 1px solid #eef0f4;
}

.profile-section-icon {
  font-size: 20px;
  color: #4e54c8;
}

.profile-section-title {
  font-size: 16px;
  font-weight: 600;
  margin: 0;
  color: #1a1a2e;
}

.profile-submit-btn {
  padding: 8px 28px;
  border-radius: 8px;
  font-weight: 500;
}

/* ── Responsive ── */
@media (max-width: 576px) {
  .profile-header-content {
    flex-direction: column;
    align-items: center;
    text-align: center;
    padding: 0 20px 24px;
    margin-top: -44px;
    gap: 0;
  }

  .profile-header-info {
    padding-top: 12px;
    align-items: center;
  }

  .profile-meta {
    justify-content: center;
  }

  .profile-avatar-img,
  .profile-avatar-placeholder {
    width: 88px;
    height: 88px;
    font-size: 30px;
  }

  .profile-display-name {
    font-size: 18px;
  }

  .profile-section-card {
    padding: 20px;
  }

  .profile-banner {
    height: 120px;
  }
}
</style>

<style>
/* Dark theme overrides (unscoped to match body class) */
.dark-theme .profile-header-card,
.dark-theme .profile-section-card {
  background: #2d2d2d;
  box-shadow: 0 1px 3px rgba(0,0,0,.2), 0 4px 12px rgba(0,0,0,.1);
}

.dark-theme .profile-banner {
  background: linear-gradient(135deg, #2d3180 0%, #4a47a3 50%, #6366a0 100%);
}

.dark-theme .profile-display-name,
.dark-theme .profile-section-title {
  color: #e0e0e0;
}

.dark-theme .profile-username {
  color: #9ca3af;
}

.dark-theme .profile-email {
  color: #7b8394;
}

.dark-theme .profile-meta-dot {
  background: #555;
}

.dark-theme .profile-section-header {
  border-bottom-color: #3d3d3d;
}

.dark-theme .profile-avatar-img,
.dark-theme .profile-avatar-placeholder {
  border-color: #2d2d2d;
}
</style>
